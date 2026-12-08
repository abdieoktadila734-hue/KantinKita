@props([
    'status' => '',
    'pulse' => false,
    'label' => null,
])

@php
    $key = strtolower((string) $status);

    $success = ['bg-success-soft text-success border-success/25', 'bg-success'];
    $warning = ['bg-warning-soft text-warning border-warning/25', 'bg-warning'];
    $danger = ['bg-danger-soft text-danger border-danger/25', 'bg-danger'];
    $info = ['bg-info-soft text-info border-info/25', 'bg-info'];
    $neutral = ['bg-surface-muted text-ink-secondary border-line', 'bg-ink-muted'];

    $map = [
        'buka' => [$success, 'Buka'],
        'selesai' => [$success, 'Selesai'],
        'diterima' => [$success, 'Uang Diterima'],
        'aktif' => [$success, 'Aktif'],
        'hadir' => [$success, 'Hadir'],
        'lunas' => [$success, 'Lunas'],
        'terbit' => [$success, 'Terbit'],
        'tersedia' => [$success, 'Tersedia'],
        'masuk' => [$success, 'Masuk'],

        'terjadwal' => [$warning, 'Terjadwal'],
        'belum_lunas' => [$warning, 'Belum Lunas'],
        'menunggu' => [$warning, 'Menunggu'],
        'hampir_habis' => [$warning, 'Hampir Habis'],
        'renovasi' => [$warning, 'Renovasi'],
        'keluar' => [$warning, 'Keluar'],

        'penyesuaian' => [$info, 'Penyesuaian'],
        'tunai' => [$info, 'Tunai'],

        'draft' => [$neutral, 'Draft'],
        'arsip' => [$neutral, 'Arsip'],

        'tutup' => [$danger, 'Tutup'],
        'dibatalkan' => [$danger, 'Dibatalkan'],
        'nonaktif' => [$danger, 'Nonaktif'],
        'tidak_hadir' => [$danger, 'Tidak Hadir'],
        'habis' => [$danger, 'Habis'],
        'rusak' => [$danger, 'Rusak'],
    ];

    [$tone, $defaultLabel] = $map[$key] ?? [$neutral, ucfirst(str_replace('_', ' ', $key))];
    [$style, $dotColor] = $tone;
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {$style}"]) }}>
    <span class="relative flex h-2 w-2">
        @if ($pulse)
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $dotColor }} opacity-60"></span>
        @endif
        <span class="relative inline-flex rounded-full h-2 w-2 {{ $dotColor }}"></span>
    </span>
    <span>{{ $label ?? $defaultLabel }}</span>
</span>
