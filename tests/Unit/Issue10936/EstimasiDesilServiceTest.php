<?php

namespace Tests\Unit\Issue10936;

use App\Services\EstimasiDesilService;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #10936 — Penghitungan estimasi lokal desil DTSEN.
 * Skor mengikuti rancangan algoritma pada issue (bobot PMT lokal).
 */
class EstimasiDesilServiceTest extends TestCase
{
    public function test_keluarga_mampu_mendapat_skor_tinggi(): void
    {
        $skor = EstimasiDesilService::hitungSkor([
            'jenis_lantai' => 'keramik',
            'jenis_dinding' => 'tembok',
            'jenis_atap' => 'genteng',
            'sumber_air' => 'pdam',
            'jenis_jamban' => 'kloset',
            'daya_listrik' => '1300va',
            'kepemilikan_kendaraan' => 'mobil',
            'punya_tv' => true,
            'punya_kulkas' => true,
            'punya_mesin_cuci' => true,
            'punya_komputer' => true,
            'luas_lahan_ha' => 1.2,
            'pendidikan_kk' => 'sarjana',
            'pekerjaan_kk' => 'pns',
            'status_usaha' => 'tetap',
            'jumlah_jiwa' => 2,
            'punya_jaminan_kes' => true,
        ]);

        // 10+8+6 + 8+7+5 + 10+8+7 + 8+6 + 8+5 = 96
        $this->assertSame(96.0, $skor);
    }

    public function test_keluarga_rentan_mendapat_skor_rendah(): void
    {
        $skor = EstimasiDesilService::hitungSkor([
            'jenis_lantai' => 'tanah',
            'jenis_dinding' => 'anyaman',
            'jenis_atap' => 'daun',
            'sumber_air' => 'sungai',
            'jenis_jamban' => 'tidak_ada',
            'daya_listrik' => 'tidak_ada',
            'pendidikan_kk' => 'tidak_sekolah',
            'pekerjaan_kk' => 'buruh_tani',
            'ada_disabilitas' => true,
            'ada_lansia_tidak_kerja' => true,
            'jumlah_balita' => 3,
            'kk_perempuan' => true,
            'bpjs_pbi' => true,
            'jumlah_jiwa' => 8,
        ]);

        // Buruh tani (1) dikurangi penyesuaian kerentanan, lalu di-max(0, ...).
        $this->assertSame(0.0, $skor);
    }

    public function test_pembagian_desil_ntile(): void
    {
        $daftar = [];
        for ($i = 1; $i <= 100; $i++) {
            $daftar[] = ['kk_id' => $i, 'skor' => (float) $i];
        }

        $hasil = EstimasiDesilService::hitungDesil($daftar);

        $this->assertSame(1, $hasil[0]['desil_estimasi']);
        $this->assertSame(5, $hasil[49]['desil_estimasi']);
        $this->assertSame(10, $hasil[99]['desil_estimasi']);
        $this->assertCount(10, array_unique(array_column($hasil, 'desil_estimasi')));
    }

    public function test_desil_untuk_kk_sedikit_tidak_melebihi_10(): void
    {
        $hasil = EstimasiDesilService::hitungDesil([
            ['kk_id' => 2, 'skor' => 50.0],
            ['kk_id' => 1, 'skor' => 10.0],
        ]);

        $this->assertSame(1, $hasil[0]['kk_id']);
        $this->assertSame(6, $hasil[1]['desil_estimasi']);
    }

    public function test_ringkasan_per_desil_menghitung_jumlah_dan_persen(): void
    {
        $hasil = [];
        for ($i = 1; $i <= 20; $i++) {
            $hasil[] = ['kk_id' => $i, 'skor' => (float) $i];
        }
        $hasil = EstimasiDesilService::hitungDesil($hasil);

        $ringkasan = EstimasiDesilService::ringkasanPerDesil($hasil);

        $this->assertCount(10, $ringkasan);
        $this->assertSame(2, $ringkasan[0]['jumlah']);
        $this->assertSame(10.0, $ringkasan[0]['persen']);
        $this->assertSame(20, array_sum(array_column($ringkasan, 'jumlah')));
    }

    public function test_ringkasan_per_desil_kosong(): void
    {
        $ringkasan = EstimasiDesilService::ringkasanPerDesil([]);

        $this->assertCount(10, $ringkasan);
        $this->assertSame(0, $ringkasan[0]['jumlah']);
        $this->assertSame(0.0, $ringkasan[0]['persen']);
    }

    public function test_pemetaan_dari_kode_dtks(): void
    {
        $data = EstimasiDesilService::dariDataDtks([
            'kd_jenis_lantai_terluas' => '8',
            'kd_jenis_dinding' => '4',
            'kd_jenis_atap' => '2',
            'kd_sumber_air_minum' => '9',
            'kd_fasilitas_tempat_bab' => '6',
            'kd_sumber_penerangan_utama' => '4',
            'kd_televisi' => '2',
            'kd_lahan' => '1',
            'luas_lahan' => 3000,
            'kd_ada_art_usaha_sendiri_bersama' => '2',
        ], [
            [
                'kd_hubungan_dg_kk' => '1',
                'kd_pendidikan_tertinggi' => '3',
                'kd_bekerja_seminggu_lalu' => '1',
                'kd_kedudukan_di_pekerjaan' => '6',
                'penduduk' => ['sex' => '1', 'tanggallahir' => '1990-01-01'],
            ],
            [
                'kd_hubungan_dg_kk' => '2',
                'penduduk' => ['sex' => '2', 'tanggallahir' => '2024-01-01'],
            ],
        ]);

        $this->assertSame('tanah', $data['jenis_lantai']);
        $this->assertSame('anyaman', $data['jenis_dinding']);
        $this->assertSame('genteng', $data['jenis_atap']);
        $this->assertSame('sungai', $data['sumber_air']);
        $this->assertSame('tidak_ada', $data['jenis_jamban']);
        $this->assertSame('tidak_ada', $data['daya_listrik']);
        $this->assertSame(0.3, $data['luas_lahan_ha']);
        $this->assertSame('sd', $data['pendidikan_kk']);
        $this->assertSame('buruh_tani', $data['pekerjaan_kk']);
        $this->assertSame('tidak_ada', $data['status_usaha']);
        $this->assertSame(2, $data['jumlah_jiwa']);
        $this->assertSame(1, $data['jumlah_balita']);
    }
}
