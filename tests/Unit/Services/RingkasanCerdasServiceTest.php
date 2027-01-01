<?php

/*
 *
 * File ini bagian dari:
 *
 * OpenSID
 *
 * Sistem informasi desa sumber terbuka untuk memajukan desa
 *
 * Aplikasi dan source code ini dirilis berdasarkan lisensi GPL V3
 *
 * Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

namespace Tests\Unit\Services;

use App\Services\RingkasanCerdasService;
use PHPUnit\Framework\TestCase;

if (! defined('BASEPATH')) {
    define('BASEPATH', dirname(__DIR__, 3) . '/');
}

class RingkasanCerdasServiceTest extends TestCase
{
    private RingkasanCerdasService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RingkasanCerdasService();
    }

    public function test_ringkasan_otomatis_menghasilkan_narasi_indonesia(): void
    {
        $angkaKunci = [
            'penduduk' => [
                'nilai'  => 2450,
                'delta'  => 15,
                'persen' => 0.6,
            ],
            'keluarga' => [
                'nilai' => 720,
                'delta' => 4,
            ],
            'rentan' => [
                'lansia'        => 260,
                'lansia_delta'  => 10,
                'lansia_persen' => 4.0,
                'disabilitas'   => 12,
            ],
            'surat' => [
                'nilai'     => 84,
                'rata_hari' => 1.5,
            ],
            'pengaduan' => [
                'nilai'        => 3,
                'lewat_7_hari' => 1,
            ],
            'anggaran' => [
                'tahun'     => 2026,
                'anggaran'  => 1000000000,
                'realisasi' => 725000000,
                'persen'    => 72.5,
            ],
            'bantuan' => [
                'nilai'         => 180,
                'program_aktif' => 3,
            ],
            'pembangunan' => [
                'tahun'  => 2026,
                'nilai'  => 6,
                'persen' => 65.0,
            ],
            'diperbarui_pada' => '2026-12-31 10:00:00',
        ];

        $hasil = $this->service->buatRingkasanOtomatis($angkaKunci, 'Desa Sukamaju');

        $this->assertArrayHasKey('paragraf', $hasil);
        $this->assertArrayHasKey('kalimat', $hasil);
        $this->assertCount(8, $hasil['kalimat']);
        $this->assertStringContainsString('Desa Sukamaju', $hasil['paragraf']);
        $this->assertStringContainsString('2.450 jiwa', $hasil['paragraf']);
        $this->assertStringContainsString('jumlah lansia', strtolower($hasil['paragraf']));
        $this->assertStringContainsString('naik 4,0% dibanding bulan lalu', $hasil['paragraf']);
        $this->assertStringContainsString('84 surat', $hasil['paragraf']);
        $this->assertStringContainsString('melewati 7 hari', $hasil['paragraf']);
        $this->assertStringContainsString('72,5%', $hasil['paragraf']);
    }

    public function test_filter_daftar_dataset_berdasarkan_topik_pencarian_dan_whitelist(): void
    {
        $katalog = $this->service->katalogDataset();

        $keuangan = $this->service->filterDaftarDataset($katalog, 'keuangan');
        $this->assertCount(1, $keuangan);
        $this->assertSame('keuangan-apbdes', $keuangan[0]['slug']);

        $cariUsia = $this->service->filterDaftarDataset($katalog, 'semua', 'usia');
        $this->assertCount(1, $cariUsia);
        $this->assertSame('penduduk-kelompok-usia', $cariUsia[0]['slug']);

        $publikOnly = $this->service->filterDaftarDataset(
            $katalog,
            'semua',
            '',
            true,
            ['penduduk-jenis-kelamin', 'keuangan-apbdes']
        );
        $this->assertCount(2, $publikOnly);
        $this->assertSame(
            ['penduduk-jenis-kelamin', 'keuangan-apbdes'],
            array_column($publikOnly, 'slug')
        );
    }

    public function test_payload_publik_tertutup_ketika_setting_default_nonaktif(): void
    {
        $payload = $this->service->payloadPublik();

        $this->assertFalse($payload['aktif']);
        $this->assertSame([], $payload['angka_kunci']);
        $this->assertNull($payload['ringkasan']);
        $this->assertSame([], $payload['datasets']);
        $this->assertFalse($this->service->datasetBolehPublik('penduduk-jenis-kelamin'));
    }

    public function test_format_csv_menyertakan_bom_dan_mencegah_formula_injection(): void
    {
        $dataset = [
            'meta' => [
                'slug' => 'uji-csv',
            ],
            'columns' => ['Label', 'Nilai', 'Catatan'],
            'rows'    => [
                ['Laki-laki', 120, '=SUM(A1:A2)'],
                ['Perempuan', 130, '+cmd'],
            ],
        ];

        $csv = $this->service->formatCsv($dataset);

        $this->assertStringStartsWith('ringkasan-cerdas-uji-csv-', $csv['filename']);
        $this->assertStringEndsWith('.csv', $csv['filename']);
        $this->assertSame('text/csv; charset=UTF-8', $csv['mime']);
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv['content']);
        $this->assertStringContainsString("'=SUM(A1:A2)", $csv['content']);
        $this->assertStringContainsString("'+cmd", $csv['content']);
        $this->assertStringContainsString('Laki-laki,120', $csv['content']);
    }

    public function test_daftar_topik_dan_katalog_valid(): void
    {
        $topik = $this->service->daftarTopik();
        $this->assertNotEmpty($topik);
        $this->assertSame('semua', $topik[0]['slug']);

        $slugTopik = array_column($topik, 'slug');
        foreach ($this->service->katalogDataset() as $ds) {
            $this->assertContains($ds['topik'], $slugTopik);
            $this->assertNotEmpty($ds['slug']);
            $this->assertNotEmpty($ds['judul']);
        }
    }
}
