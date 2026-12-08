<x-layouts.dashboard title="Kelola Admin">
    <x-page-header
        title="Akun Administrator"
        subtitle="Kelola akun yang dapat mengakses seluruh data dan pengaturan sistem kantin."
    >
        <x-slot:actions>
            <x-button :href="route('admin.admin.create')">+ Tambah Admin</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$admins">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.admin.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau telepon..." class="flex-1 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <x-button type="submit" variant="secondary">Cari</x-button>
                @if ($search)
                    <x-button :href="route('admin.admin.index')" variant="ghost">Reset</x-button>
                @endif
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="nama" label="Nama" />
                <x-sort-header column="email" label="Email" />
                <th class="px-4 py-3.5">Telepon</th>
                <x-sort-header column="created_at" label="Dibuat" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($admins as $admin)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <span class="h-9 w-9 rounded-xl bg-brand-soft text-brand-soft-text font-display font-bold flex items-center justify-center shrink-0">{{ strtoupper(substr($admin->nama, 0, 1)) }}</span>
                        <div>
                            <p class="font-semibold text-ink">{{ $admin->nama }}</p>
                            @if ((int) auth('admin')->id() === (int) $admin->id)
                                <span class="text-[11px] font-semibold text-brand">Akun Anda</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $admin->email }}</td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $admin->no_telepon ?? '-' }}</td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">{{ tanggal_id($admin->created_at, 'd M Y') }}</td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.admin.edit', $admin)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.admin.destroy', $admin)),
                                title: 'Hapus Akun Admin?',
                                message: @js('Akun ' . $admin->nama . ' tidak akan bisa masuk lagi ke panel admin.'),
                                name: 'admin-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="p-8">
                    <x-empty-state title="Admin tidak ditemukan" description="Ubah kata kunci pencarian atau tambah akun admin baru." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
