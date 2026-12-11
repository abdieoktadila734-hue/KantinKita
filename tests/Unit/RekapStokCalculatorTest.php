<?php

namespace Tests\Unit;

use App\Services\RekapStokCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RekapStokCalculatorTest extends TestCase
{
    public function test_calculate_product_returns_expected_qty_and_revenue(): void
    {
        $calculator = new RekapStokCalculator();
        $result = $calculator->calculateProduct(30, 5, 3500);

        $this->assertSame(25, $result['terjual']);
        $this->assertSame(3500.0, $result['harga_satuan']);
        $this->assertSame(87500.0, $result['pendapatan_seharusnya']);
    }

    public function test_calculate_product_throws_when_closing_exceeds_opening(): void
    {
        $calculator = new RekapStokCalculator();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Stok akhir tidak boleh lebih besar dari stok awal.');

        $calculator->calculateProduct(10, 15, 2000);
    }

    public function test_calculate_product_throws_on_negative_stock(): void
    {
        $calculator = new RekapStokCalculator();

        $this->expectException(InvalidArgumentException::class);

        $calculator->calculateProduct(-1, 0, 2000);
    }

    public function test_calculate_summary_identifies_untung_rugi_and_sesuai(): void
    {
        $calculator = new RekapStokCalculator();
        $items = [
            ['stok_awal' => 20, 'stok_akhir' => 5, 'harga' => 5000],  // 15 * 5000 = 75000
            ['stok_awal' => 10, 'stok_akhir' => 0, 'harga' => 2500],  // 10 * 2500 = 25000
        ];

        $untung = $calculator->calculateSummary($items, 115000);
        $this->assertSame(25, $untung['total_terjual']);
        $this->assertSame(100000.0, $untung['total_pendapatan_seharusnya']);
        $this->assertSame(15000.0, $untung['selisih']);
        $this->assertSame('UNTUNG', $untung['status_hasil']);

        $rugi = $calculator->calculateSummary($items, 90000);
        $this->assertSame(-10000.0, $rugi['selisih']);
        $this->assertSame('RUGI', $rugi['status_hasil']);

        $sesuai = $calculator->calculateSummary($items, 100000);
        $this->assertSame(0.0, $sesuai['selisih']);
        $this->assertSame('SESUAI', $sesuai['status_hasil']);
    }
}

