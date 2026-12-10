<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Ngatur data akun admin sistem.
class AdminController extends Controller
{
    // Nampilin daftar admin, bisa cari dan urutin data.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $admins = Admin::query()
            ->search($search)
            ->sortWithWhitelist($sort, $dir, [
                'nama' => 'nama',
                'email' => 'email',
                'created_at' => 'created_at',
            ], 'nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.admin.index', compact('admins', 'search'));
    }

    // Siapkan form untuk menambah data.
    public function create(): View
    {
        return view('admin.admin.form', ['admin' => new Admin(), 'isEdit' => false]);
    }

    // Simpan akun admin baru.
    public function store(AdminRequest $request): RedirectResponse
    {
        Admin::create($request->validated());

        return redirect()->route('admin.admin.index')
            ->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    // Ambil data yang dipilih untuk form ubah.
    public function edit(Admin $admin): View
    {
        return view('admin.admin.form', ['admin' => $admin, 'isEdit' => true]);
    }

    // Update data admin; kalau password dikosongin, pakai password lama.
    public function update(AdminRequest $request, Admin $admin): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $admin->update($data);

        return redirect()->route('admin.admin.index')
            ->with('success', "Data admin {$admin->nama} berhasil diperbarui.");
    }

    // Hapus akun admin, tapi akun yang lagi dipakai dan admin terakhir nggak bisa dihapus.
    public function destroy(Admin $admin): RedirectResponse
    {
        // Jangan sampai admin hapus akunnya sendiri yang lagi login.
        if ((int) auth('admin')->id() === (int) $admin->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun admin yang sedang digunakan.');
        }

        // Pastiin minimal masih ada satu akun admin di sistem.
        if (Admin::count() <= 1) {
            return back()->with('error', 'Minimal harus tersisa satu akun admin pada sistem.');
        }

        $nama = $admin->nama;
        $admin->delete();

        return redirect()->route('admin.admin.index')
            ->with('success', "Akun admin {$nama} berhasil dihapus.");
    }
}

