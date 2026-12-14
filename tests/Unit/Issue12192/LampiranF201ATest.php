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

namespace Tests\Unit\Issue12192;

use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12192 — Lampiran F-2.01A (Permendagri No. 6 Tahun 2026).
 */
class LampiranF201ATest extends TestCase
{
    private string $basePath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->basePath = __DIR__ . '/../../..';
    }

    public function test_template_bawaan_kematian_dan_kelahiran_memakai_f201a(): void
    {
        $templates = json_decode(file_get_contents($this->basePath . '/storage/app/template/impor/template-surat-tinymce.json'), true);

        $byUrl = [];
        foreach ($templates as $template) {
            if (isset($template['url_surat'])) {
                $byUrl[$template['url_surat']] = $template;
            }
        }

        $this->assertSame('F-2.01-A', $byUrl['sistem-surat-keterangan-kematian']['lampiran'] ?? null);
        $this->assertSame('F-2.01-A', $byUrl['sistem-surat-keterangan-kelahiran']['lampiran'] ?? null);
    }

    public function test_folder_lampiran_f201a_ada(): void
    {
        $this->assertFileExists($this->basePath . '/storage/app/template/lampiran/f-2.01-a/data.php');
        $this->assertFileExists($this->basePath . '/storage/app/template/lampiran/f-2.01-a/view.php');
    }

    public function test_view_f201a_sesuai_permendagri_6_2026_dan_font_lebih_besar(): void
    {
        $view = file_get_contents($this->basePath . '/storage/app/template/lampiran/f-2.01-a/view.php');

        $this->assertStringContainsString('Kode . F-2.01A', $view);
        $this->assertStringContainsString('font-size: 9pt', $view);
        $this->assertStringNotContainsString('font-size: 7pt', $view);
        $this->assertStringContainsString('checklist($format_f201, 1)', $view);
        $this->assertStringContainsString('checklist($format_f201, 2)', $view);
        $this->assertStringContainsString('checklist($format_f201, 7)', $view);
        $this->assertStringContainsString('<strong>DATA SUBJEK AKTA</strong>', $view);
        $this->assertStringContainsString('<strong>KELAHIRAN</strong>', $view);
        $this->assertStringContainsString('<strong>YANG LAHIR MATI</strong>', $view);
        $this->assertStringContainsString('<strong>KEMATIAN</strong>', $view);
        $this->assertStringNotContainsString('Pembatalan Perkawinan', $view);
    }

    public function test_data_f201a_memetakan_url_surat_ke_format(): void
    {
        $data = file_get_contents($this->basePath . '/storage/app/template/lampiran/f-2.01-a/data.php');

        $this->assertStringContainsString("'surat-keterangan-kematian'", $data);
        $this->assertStringContainsString('$format_f201          = 7;', $data);
        $this->assertStringContainsString("'surat-keterangan-lahir-mati'", $data);
        $this->assertStringContainsString('$format_f201           = 2;', $data);
        $this->assertStringContainsString('$format_f201           = 1;', $data);
        $this->assertStringContainsString('$tampil_data_subjek_akta_1 = true;', $data);
    }
}
