<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Mengelola data akun administrator sistem.
class AdminController extends Controller
{
    // Menampilkan daftar admin dengan pencarian dan pengurutan.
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

    public function create(): View
    {
        return view('admin.admin.form', ['admin' => new Admin(), 'isEdit' => false]);
    }

    // Menyimpan akun admin baru.
    public function store(AdminRequest $request): RedirectResponse
    {
        Admin::create($request->validated());

        return redirect()->route('admin.admin.index')
            ->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    public function edit(Admin $admin): View
    {
        return view('admin.admin.form', ['admin' => $admin, 'isEdit' => true]);
    }

    // Memperbarui data admin; pertahankan password lama jika field password kosong.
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

    // Menghapus akun admin dengan perlindungan agar akun aktif dan admin terakhir tetap aman.
    public function destroy(Admin $admin): RedirectResponse
    {
        // Cegah admin menghapus akunnya sendiri yang sedang login.
        if ((int) auth('admin')->id() === (int) $admin->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun admin yang sedang digunakan.');
        }

        // Pastikan sistem selalu memiliki minimal satu akun admin.
        if (Admin::count() <= 1) {
            return back()->with('error', 'Minimal harus tersisa satu akun admin pada sistem.');
        }

        $nama = $admin->nama;
        $admin->delete();

        return redirect()->route('admin.admin.index')
            ->with('success', "Akun admin {$nama} berhasil dihapus.");
    }
}

