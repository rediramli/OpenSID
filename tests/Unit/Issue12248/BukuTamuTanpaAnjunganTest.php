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

namespace Tests\Unit\Issue12248;

use Modules\BukuTamu\Models\TamuModel;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12248 — Buku Tamu tersedia tanpa perangkat anjungan.
 */
class BukuTamuTanpaAnjunganTest extends TestCase
{
    public function test_frontend_buku_tamu_tidak_digerbang_anjungan(): void
    {
        $controller = file_get_contents(__DIR__ . '/../../../Modules/BukuTamu/Http/Controllers/FrontEnd/BukuTamuController.php');

        $this->assertStringNotContainsString('cek_anjungan', $controller);
        $this->assertStringContainsString("setting('layanan_mandiri')", $controller);
    }

    public function test_frontend_buku_tamu_tidak_memiliki_use_ganda(): void
    {
        $controller = file_get_contents(__DIR__ . '/../../../Modules/BukuTamu/Http/Controllers/FrontEnd/BukuTamuController.php');

        $this->assertSame(1, substr_count($controller, 'use App\\Enums\\JawabanKepuasanEnum;'));
    }

    public function test_model_tamu_memakai_tabel_buku_tamu(): void
    {
        $model = new TamuModel();

        $this->assertSame('buku_tamu', $model->getTable());
        $this->assertSame([], $model->getGuarded());
        $this->assertSame(0, TamuModel::BARU);
        $this->assertSame(1, TamuModel::SELESAI);
    }
}
