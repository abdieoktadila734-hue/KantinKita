<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// Atur export laporan KantinKita ke Excel sekalian sama tampilan sheet-nya.
class LaporanExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithTitle
{
    // Simpan data laporan yang nanti dipakai saat membuat file Excel.
    /**
     * @param  array<int, string>  $headings
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<string, string>  $meta
     */
    public function __construct(
        private readonly string $title,
        private readonly array $headings,
        private readonly array $rows,
        private readonly array $meta = [],
    ) {}

    // Siapin baris data yang bakal dimasukin ke sheet Excel.
    public function collection(): Collection
    {
        return collect($this->rows);
    }

    // Nentuin judul kolom buat baris header tabel Excel.
    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return $this->headings;
    }

    // Potong nama sheet maksimal 30 huruf sesuai aturan batas dari Excel.
    public function title(): string
    {
        return mb_substr($this->title, 0, 30);
    }

    // Rapihin tampilan sheet pas udah jadi: tambah kop, warna header, border, freeze, sama filter.
    /**
     * @return array<string, callable>
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $lastColumn = $sheet->getHighestColumn();
                $lastRow = $sheet->getHighestRow();

                $sheet->insertNewRowBefore(1, 4);

                $sheet->mergeCells("A1:{$lastColumn}1");
                $sheet->setCellValue('A1', 'KANTINKITA — '.$this->title);
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15)->getColor()->setRGB('2F4F46');
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $metaLines = collect($this->meta)
                    ->map(fn (string $value, string $label): string => $label.': '.$value)
                    ->implode('   •   ');

                $sheet->mergeCells("A2:{$lastColumn}2");
                $sheet->setCellValue('A2', $metaLines ?: 'Sistem Informasi Kantin Sekolah');
                $sheet->getStyle('A2')->getFont()->setSize(9)->getColor()->setRGB('5F7268');

                $sheet->mergeCells("A3:{$lastColumn}3");
                $sheet->setCellValue('A3', 'Dicetak: '.now()->translatedFormat('d F Y, H:i').' WIB · KantinKita');
                $sheet->getStyle('A3')->getFont()->setSize(9)->getColor()->setRGB('5F7268');

                $headingRow = 5;
                $sheet->getStyle("A{$headingRow}:{$lastColumn}{$headingRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'F7FBF8'], 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '5A8C85']],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension($headingRow)->setRowHeight(24);
                $sheet->getStyle("A{$headingRow}:{$lastColumn}{$lastRow}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D6E4D9']]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);

                if ($lastRow >= 6) {
                    $sheet->getStyle("A6:{$lastColumn}{$lastRow}")->getAlignment()->setWrapText(false);
                }

                $sheet->freezePane("A6");
                $sheet->setAutoFilter("A{$headingRow}:{$lastColumn}{$headingRow}");
            },
        ];
    }
}
