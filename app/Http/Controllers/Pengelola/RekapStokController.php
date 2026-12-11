<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\PengelolaKantin;
use App\Models\RekapStokHarian;
use App\Services\RekapStokHarianService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Throwable;

// Manage the 3-step daily stock recap page for Kantin Utama managers.
class RekapStokController extends Controller
{
    /**
     * Display the daily stock recap page for the selected date (default: today).
     */
    public function index(Request $request): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user()->loadMissing('kantin');
        abort_unless($pengelola->kantin?->nama_kantin === 'Kantin Utama', 403, 'Fitur ini khusus untuk pengelola Kantin Utama.');

        $today = now('Asia/Jakarta')->toDateString();
        $requestedDate = $request->query('tanggal');
        $tanggal = $today;

        if (is_string($requestedDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
            $parsed = Carbon::createFromFormat('Y-m-d', $requestedDate, 'Asia/Jakarta');
            if ($parsed && $parsed->toDateString() <= $today) {
                $tanggal = $parsed->toDateString();
            }
        }

        $rekap = RekapStokHarian::query()
            ->with([
                'detail' => fn ($query) => $query->with('menu')->orderBy('nama_menu'),
                'pembayaranPemasok',
            ])
            ->where('kantin_id', $pengelola->kantin_id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        $menus = Menu::query()
            ->with('pemasok')
            ->where('kantin_id', $pengelola->kantin_id)
            ->orderBy('nama_menu')
            ->get();

        // Prefill suggestion: previous day's closing stock per menu_id (if a finalized recap exists).
        $previousDate = Carbon::createFromFormat('Y-m-d', $tanggal, 'Asia/Jakarta')
            ->subDay()
            ->toDateString();
        $previousRekap = RekapStokHarian::query()
            ->with('detail')
            ->where('kantin_id', $pengelola->kantin_id)
            ->whereDate('tanggal', $previousDate)
            ->where('status', 'selesai')
            ->first();

        $previousClosingByMenu = [];
        if ($previousRekap) {
            foreach ($previousRekap->detail as $detailRow) {
                if ($detailRow->menu_id && $detailRow->stok_setelah_istirahat_kedua !== null) {
                    $previousClosingByMenu[(int) $detailRow->menu_id] = (int) $detailRow->stok_setelah_istirahat_kedua;
                }
            }
        }

        $isFinalized = $rekap?->status === 'selesai';
        $canEdit = $isFinalized
            && ! $rekap->diterima_admin_pada
            && $rekap->pembayaranPemasok->every(fn ($pembayaran) => ! $pembayaran->dibayar_pada);

        $productsPayload = $menus->map(function (Menu $menu) use ($previousClosingByMenu): array {
            return [
                'id' => (int) $menu->id,
                'nama_menu' => $menu->nama_menu,
                'deskripsi' => $menu->deskripsi ?: 'Belum ada deskripsi produk.',
                'harga' => (float) $menu->harga,
                'foto_url' => $menu->foto_url,
                'suggested_stok_awal' => $previousClosingByMenu[(int) $menu->id] ?? null,
            ];
        })->values();

        $savedItemsPayload = [];
        if ($rekap) {
            foreach ($rekap->detail as $baris) {
                if ($baris->menu_id) {
                    $stokAkhir = $baris->stok_setelah_istirahat_kedua ?? $baris->stok_setelah_istirahat_pertama ?? $baris->stok_awal;
                    $savedItemsPayload[(int) $baris->menu_id] = [
                        'stok_awal' => (int) $baris->stok_awal,
                        'stok_akhir' => (int) $stokAkhir,
                        'harga' => (float) $baris->harga_satuan,
                        'nama_menu' => $baris->nama_menu,
                        'foto_url' => $baris->menu?->foto_url,
                    ];
                }
            }
        }

        $tanggalFormatted = Carbon::createFromFormat('Y-m-d', $tanggal, 'Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('l, d F Y');

        return view('pengelola.rekap-stok.index', [
            'pengelola' => $pengelola,
            'rekap' => $rekap,
            'menus' => $menus,
            'tanggal' => $tanggal,
            'today' => $today,
            'tanggalFormatted' => $tanggalFormatted,
            'isFinalized' => $isFinalized,
            'canEdit' => $canEdit,
            'productsPayload' => $productsPayload,
            'savedItemsPayload' => $savedItemsPayload,
            'hasPreviousSuggestion' => ! empty($previousClosingByMenu),
        ]);
    }

    /**
     * Save or update the finalized daily stock recap for the selected date.
     */
    public function simpan(Request $request, RekapStokHarianService $service): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user()->loadMissing('kantin');
        abort_unless($pengelola->kantin?->nama_kantin === 'Kantin Utama', 403);

        $today = now('Asia/Jakarta')->toDateString();
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.$today],
            'rekap_id' => ['nullable', 'integer', 'exists:rekap_stok_harian,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.stok_awal' => ['required', 'integer', 'min:0'],
            'items.*.stok_akhir' => ['required', 'integer', 'min:0', 'lte:items.*.stok_awal'],
            'uang_diterima' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'tanggal.before_or_equal' => 'Tanggal rekap tidak boleh melebihi hari ini.',
            'items.*.stok_awal.required' => 'Stok awal wajib diisi.',
            'items.*.stok_awal.integer' => 'Stok awal harus berupa angka bulat.',
            'items.*.stok_awal.min' => 'Stok awal tidak boleh negatif.',
            'items.*.stok_akhir.required' => 'Stok akhir wajib diisi.',
            'items.*.stok_akhir.integer' => 'Stok akhir harus berupa angka bulat.',
            'items.*.stok_akhir.min' => 'Stok akhir tidak boleh negatif.',
            'items.*.stok_akhir.lte' => 'Stok akhir tidak boleh lebih besar dari stok awal.',
            'uang_diterima.required' => 'Uang diterima wajib diisi.',
            'uang_diterima.numeric' => 'Uang diterima harus berupa angka.',
            'uang_diterima.min' => 'Uang diterima tidak boleh negatif.',
        ]);

        $rekapEdit = null;
        if (! empty($data['rekap_id'])) {
            $rekapEdit = RekapStokHarian::query()->findOrFail($data['rekap_id']);
            abort_unless((int) $rekapEdit->kantin_id === (int) $pengelola->kantin_id, 403);
        }

        try {
            $rekap = $service->simpanRekapHarian(
                $pengelola,
                $data['tanggal'],
                $data['items'],
                $data['uang_diterima'],
                $data['catatan'] ?? null,
                $rekapEdit
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Rekap harian gagal disimpan. Silakan periksa kembali isian Anda.');
        }

        return redirect()
            ->route('pengelola.rekap-stok.index', ['tanggal' => $rekap->tanggal->toDateString()])
            ->with('success', 'Rekap untuk tanggal ini sudah disimpan.');
    }

    // Legacy endpoints preserved for backwards compatibility with existing routes/tests.
    public function mulai(Request $request, RekapStokHarianService $service): RedirectResponse
    {
        $data = $request->validate([
            'stok' => ['required', 'array', 'min:1'],
            'stok.*' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $rekap = $service->mulai(auth('pengelola')->user(), $data['stok']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Hitungan stok awal gagal disimpan. Silakan muat ulang lalu coba kembali.');
        }

        return redirect()->route('pengelola.rekap-stok.index')
            ->with('success', "Stok awal {$rekap->tanggal->format('d/m/Y')} berhasil disimpan.");
    }

    public function istirahatPertama(Request $request, RekapStokHarian $rekap, RekapStokHarianService $service): RedirectResponse
    {
        return $this->simpanHitungan($request, $rekap, $service, true);
    }

    public function istirahatKedua(Request $request, RekapStokHarian $rekap, RekapStokHarianService $service): RedirectResponse
    {
        return $this->simpanHitungan($request, $rekap, $service, false);
    }

    public function ulangiHitungan(Request $request, RekapStokHarian $rekap, RekapStokHarianService $service): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        abort_unless((int) $rekap->kantin_id === (int) $pengelola->kantin_id, 403);

        $data = $request->validate([
            'tahap' => ['required', 'in:pertama,kedua'],
        ]);

        try {
            $service->bukaUlangHitungan($pengelola, $rekap, $data['tahap']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Hitungan stok tidak dapat diulangi. Silakan muat ulang lalu coba kembali.');
        }

        return redirect()->route('pengelola.rekap-stok.index')->with('success', 'Silakan periksa dan ulangi hitungan stok yang dipilih.');
    }

    protected function simpanHitungan(
        Request $request,
        RekapStokHarian $rekap,
        RekapStokHarianService $service,
        bool $pertama
    ): RedirectResponse {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        abort_unless((int) $rekap->kantin_id === (int) $pengelola->kantin_id, 403);

        $data = $request->validate([
            'stok' => ['required', 'array', 'min:1'],
            'stok.*' => ['required', 'integer', 'min:0'],
            'tambahan' => ['required', 'array'],
            'tambahan.*' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $rekap = $pertama
                ? $service->catatIstirahatPertama($pengelola, $rekap, $data['stok'], $data['tambahan'])
                : $service->catatIstirahatKedua($pengelola, $rekap, $data['stok'], $data['tambahan']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Hitungan stok gagal disimpan. Silakan muat ulang lalu coba kembali.');
        }

        $message = $pertama
            ? 'Stok setelah istirahat pertama berhasil disimpan dan katalog murid diperbarui.'
            : 'Hitungan selesai. Total penjualan hari ini sudah dihitung dan dapat dilihat admin.';

        return redirect()->route('pengelola.rekap-stok.index')->with('success', $message);
    }
}
