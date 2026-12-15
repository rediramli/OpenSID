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

namespace Tests\Unit\Issue12311;

use App\Enums\StatusRedaksiEnum;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12311 — Menu Tim Redaksi (alur penerbitan bertahap).
 */
class StatusRedaksiEnumTest extends TestCase
{
    public function test_status_redaksi_terdaftar_dan_berlabel(): void
    {
        $this->assertSame('Draf', StatusRedaksiEnum::valueOf(StatusRedaksiEnum::DRAF));
        $this->assertSame('Diperiksa Editor', StatusRedaksiEnum::valueOf(StatusRedaksiEnum::DIPERIKSA_EDITOR));
        $this->assertSame('Disetujui', StatusRedaksiEnum::valueOf(StatusRedaksiEnum::DISETUJUI));
        $this->assertSame('Terbit', StatusRedaksiEnum::valueOf(StatusRedaksiEnum::TERBIT));
        $this->assertFalse(StatusRedaksiEnum::hasKey('arsip'));
    }

    public function test_hanya_terbit_yang_enabled(): void
    {
        $this->assertSame(1, StatusRedaksiEnum::enabledUntuk(StatusRedaksiEnum::TERBIT));
        $this->assertSame(0, StatusRedaksiEnum::enabledUntuk(StatusRedaksiEnum::DRAF));
        $this->assertSame(0, StatusRedaksiEnum::enabledUntuk(StatusRedaksiEnum::DIPERIKSA_EDITOR));
        $this->assertSame(0, StatusRedaksiEnum::enabledUntuk(StatusRedaksiEnum::DISETUJUI));
        $this->assertSame(StatusRedaksiEnum::TERBIT, StatusRedaksiEnum::dariEnabled(1));
        $this->assertSame(StatusRedaksiEnum::DRAF, StatusRedaksiEnum::dariEnabled(0));
    }

    public function test_transisi_penulis_hanya_bisa_mengajukan(): void
    {
        $this->assertTrue(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DRAF, StatusRedaksiEnum::DIPERIKSA_EDITOR, 'penulis'));
        $this->assertFalse(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DIPERIKSA_EDITOR, StatusRedaksiEnum::DISETUJUI, 'penulis'));
        $this->assertFalse(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DISETUJUI, StatusRedaksiEnum::TERBIT, 'penulis'));
        $this->assertFalse(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DRAF, StatusRedaksiEnum::TERBIT, 'penulis'));
    }

    public function test_transisi_editor_mengikuti_alur(): void
    {
        $this->assertTrue(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DIPERIKSA_EDITOR, StatusRedaksiEnum::DISETUJUI, 'editor'));
        $this->assertTrue(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DIPERIKSA_EDITOR, StatusRedaksiEnum::DRAF, 'editor'));
        $this->assertTrue(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DISETUJUI, StatusRedaksiEnum::TERBIT, 'editor'));
        $this->assertTrue(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::TERBIT, StatusRedaksiEnum::DRAF, 'editor'));
        $this->assertFalse(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DRAF, StatusRedaksiEnum::TERBIT, 'editor'));
        $this->assertFalse(StatusRedaksiEnum::transisiDiizinkan(StatusRedaksiEnum::DRAF, StatusRedaksiEnum::DRAF, 'editor'));
        $this->assertFalse(StatusRedaksiEnum::transisiDiizinkan('tidak-valid', StatusRedaksiEnum::TERBIT, 'editor'));
    }
}
