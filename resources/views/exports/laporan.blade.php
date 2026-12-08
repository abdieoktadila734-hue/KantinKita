<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }} — KantinKita</title>
    <style>
        @page { margin: 26px 28px 34px 28px; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #2C3E35;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9.2px;
            line-height: 1.45;
        }
        .header {
            border-bottom: 2px solid #5A8C85;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .brand-row { width: 100%; }
        .brand-row td { vertical-align: middle; }
        .logo {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #5A8C85;
            color: #F7FBF8;
            font-size: 17px;
            font-weight: bold;
            text-align: center;
            line-height: 34px;
        }
        .brand-name {
            margin: 0;
            font-size: 17px;
            letter-spacing: -0.3px;
            color: #22332A;
        }
        .brand-sub {
            margin: 1px 0 0;
            font-size: 8px;
            color: #6B7F74;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }
        .doc-title {
            margin: 12px 0 2px;
            font-size: 15px;
            color: #22332A;
        }
        .doc-sub { margin: 0; color: #5F7268; font-size: 8.6px; }
        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            background: #EEF6F0;
            border: 1px solid #D6E4D9;
        }
        .meta td { padding: 5px 8px; font-size: 8.4px; vertical-align: top; }
        .meta .label { color: #6B7F74; width: 78px; }
        .meta .value { color: #22332A; font-weight: bold; }
        .totals { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px 10px; }
        .totals td {
            width: 50%;
            background: #F7FBF8;
            border: 1px solid #D6E4D9;
            border-left: 3px solid #74B49B;
            padding: 7px 9px;
        }
        .totals .t-label { display: block; font-size: 7.6px; color: #6B7F74; text-transform: uppercase; letter-spacing: 0.6px; }
        .totals .t-value { display: block; margin-top: 2px; font-size: 12.5px; font-weight: bold; color: #33574F; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data thead { display: table-header-group; }
        table.data th {
            background: #5A8C85;
            color: #F7FBF8;
            font-size: 7.8px;
            text-align: left;
            padding: 6px 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        table.data td {
            border-bottom: 1px solid #E1EBE4;
            padding: 5px 6px;
            font-size: 8.4px;
            vertical-align: top;
        }
        table.data tbody tr:nth-child(even) td { background: #F6FAF7; }
        table.data .num { text-align: right; white-space: nowrap; }
        .empty { padding: 18px; text-align: center; color: #6B7F74; border: 1px dashed #D6E4D9; }
        .footer-note {
            margin-top: 12px;
            padding-top: 7px;
            border-top: 1px solid #D6E4D9;
            color: #7C8F83;
            font-size: 7.6px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table class="brand-row">
            <tr>
                <td style="width: 44px;"><div class="logo">K</div></td>
                <td>
                    <p class="brand-name">KantinKita</p>
                    <p class="brand-sub">Sistem Informasi Kantin Sekolah</p>
                </td>
                <td style="text-align: right; width: 210px;">
                    <p class="doc-title">{{ $title }}</p>
                    <p class="doc-sub">Dicetak {{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB</p>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta">
        @foreach (collect($meta)->chunk(2) as $chunk)
            <tr>
                @foreach ($chunk as $label => $value)
                    <td class="label">{{ $label }}</td>
                    <td class="value">{{ $value }}</td>
                @endforeach
                @if ($chunk->count() === 1)
                    <td class="label"></td>
                    <td class="value"></td>
                @endif
            </tr>
        @endforeach
    </table>

    @if (! empty($totals))
        <table class="totals">
            <tr>
                @foreach ($totals as $total)
                    <td>
                        <span class="t-label">{{ $total['label'] }}</span>
                        <span class="t-value">{{ $total['value'] }}</span>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    @if (empty($rows))
        <div class="empty">Tidak ada data yang cocok dengan filter yang dipilih.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 28px;">No</th>
                    @foreach ($headings as $heading)
                        <th>{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        @foreach ($row as $cell)
                            <td class="{{ is_string($cell) && (str_starts_with($cell, 'Rp') || preg_match('/^\d[\d.,]*$/', $cell)) ? 'num' : '' }}">{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer-note">
        Dokumen ini dihasilkan otomatis oleh KantinKita dan mengikuti filter aktif pada halaman laporan.
        Total transaksi hanya menghitung transaksi berstatus selesai. Pembayaran kantin menggunakan tunai.
    </div>
</body>
</html>
