<?php

namespace Tests\Unit\Issue12091;

use App\Services\PerkembanganPendudukService;
use PHPUnit\Framework\TestCase;

class PerkembanganPendudukServiceTest extends TestCase
{
    public function test_total_tidak_menjumlahkan_awal_dan_akhir(): void
    {
        // Contoh klarifikasi issue: Maret sampai Agustus.
        $baris = [
            ['awal' => 7596, 'lahir' => 14, 'datang' => 11, 'meninggal' => 5, 'pindah' => 3, 'hilang' => 0, 'akhir' => 7613, 'perubahan' => 17],
            ['awal' => 7613, 'lahir' => 9, 'datang' => 32, 'meninggal' => 9, 'pindah' => 1, 'hilang' => 0, 'akhir' => 7644, 'perubahan' => 31],
            ['awal' => 7644, 'lahir' => 5, 'datang' => 9, 'meninggal' => 4, 'pindah' => 5, 'hilang' => 1, 'akhir' => 7648, 'perubahan' => 4],
        ];

        $total = PerkembanganPendudukService::totalPeriode($baris);

        $this->assertSame(7596, $total['awal']); // awal Maret, bukan dijumlah
        $this->assertSame(7648, $total['akhir']); // akhir Mei, bukan dijumlah
        $this->assertSame(28, $total['lahir']);
        $this->assertSame(52, $total['datang']);
        $this->assertSame(18, $total['meninggal']);
        $this->assertSame(9, $total['pindah']);
        $this->assertSame(1, $total['hilang']);
        $this->assertSame(52, $total['perubahan']);
        $this->assertSame($total['akhir'] - $total['awal'], $total['perubahan']);
    }

    public function test_total_periode_kosong(): void
    {
        $total = PerkembanganPendudukService::totalPeriode([]);

        $this->assertSame(0, $total['awal']);
        $this->assertSame(0, $total['akhir']);
        $this->assertSame(0, $total['perubahan']);
    }

    public function test_ringkasan_dari_laporan_tanpa_dobel_kk(): void
    {
        $laporan = [
            'penduduk_awal'  => ['WNI_L' => 100, 'WNI_P' => 90, 'WNA_L' => 3, 'WNA_P' => 2, 'KK_L' => 50, 'KK_P' => 10, 'KK' => 60],
            'penduduk_akhir' => ['WNI_L' => 101, 'WNI_P' => 90, 'WNA_L' => 3, 'WNA_P' => 2, 'KK_L' => 51, 'KK_P' => 10, 'KK' => 61],
            'kelahiran'      => ['WNI_L' => 2, 'WNI_P' => 1, 'WNA_L' => 0, 'WNA_P' => 0, 'KK' => 0],
            'kematian'       => ['WNI_L' => 0, 'WNI_P' => 0, 'WNA_L' => 0, 'WNA_P' => 1, 'KK' => 0],
            'pendatang'      => ['WNI_L' => 1, 'WNI_P' => 0, 'WNA_L' => 0, 'WNA_P' => 0, 'KK' => 1],
            'pindah'         => ['WNI_L' => 1, 'WNI_P' => 1, 'WNA_L' => 0, 'WNA_P' => 0, 'KK' => 1],
            'hilang'         => ['WNI_L' => 0, 'WNI_P' => 0, 'WNA_L' => 0, 'WNA_P' => 0, 'KK' => 0],
        ];

        $ringkasan = PerkembanganPendudukService::ringkasanDariLaporan($laporan);

        $this->assertSame(195, $ringkasan['awal']);
        $this->assertSame(196, $ringkasan['akhir']);
        $this->assertSame(3, $ringkasan['lahir']);
        $this->assertSame(1, $ringkasan['meninggal']);
        $this->assertSame(1, $ringkasan['perubahan']);
    }

    public function test_seri_periode_memakai_sumber_dan_totalnya(): void
    {
        $sumber = static fn (int $tahun, int $bulan): array => [
            'awal' => 100 * $bulan, 'lahir' => $bulan, 'datang' => 0, 'meninggal' => 0,
            'pindah' => 0, 'hilang' => 0, 'akhir' => 100 * $bulan + $bulan, 'perubahan' => $bulan,
        ];

        $hasil = PerkembanganPendudukService::seriPeriode(3, 2026, 5, 2026, $sumber);

        $this->assertCount(3, $hasil['baris']);
        $this->assertSame(2026, $hasil['baris'][0]['tahun']);
        $this->assertSame(3, $hasil['baris'][0]['bulan']);
        $this->assertSame(300, $hasil['total']['awal']);
        $this->assertSame(505, $hasil['total']['akhir']);
        $this->assertSame(12, $hasil['total']['perubahan']);
    }
}
