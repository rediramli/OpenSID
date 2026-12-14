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

namespace Tests\Unit\Issue11169;

use App\Enums\ProgramBantuanEnum;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #11169 — Pilihan baku program bantuan nasional.
 */
class ProgramBantuanEnumTest extends TestCase
{
    public function test_daftar_baku_berisi_program_nasional_utama(): void
    {
        $semua = ProgramBantuanEnum::all();

        $this->assertSame('Program Keluarga Harapan PKH', $semua[ProgramBantuanEnum::PKH]);
        $this->assertSame('Program Bantuan Sosial Sembako/BPNT', $semua[ProgramBantuanEnum::BPNT]);
        $this->assertSame('Penerima Bantuan Iuran Jaminan Kesehatan PBI JK', $semua[ProgramBantuanEnum::PBI_JK]);
        $this->assertSame('Kartu Indonesia Pintar KIP', $semua[ProgramBantuanEnum::KIP]);
        $this->assertSame('Program Bantuan Langsung Tunai BLT Dana Desa', $semua[ProgramBantuanEnum::BLT_DANA_DESA]);
    }

    public function test_normalisasi_menyamakan_alias_umum_ke_nama_baku(): void
    {
        $this->assertSame('Program Keluarga Harapan PKH', ProgramBantuanEnum::normalisasi('pkh'));
        $this->assertSame('Program Keluarga Harapan PKH', ProgramBantuanEnum::normalisasi(' Program Keluarga Harapan '));
        $this->assertSame('Program Bantuan Sosial Sembako/BPNT', ProgramBantuanEnum::normalisasi('sembako'));
        $this->assertSame('Program Bantuan Sosial Sembako/BPNT', ProgramBantuanEnum::normalisasi('BPNT'));
        $this->assertSame('Penerima Bantuan Iuran Jaminan Kesehatan PBI JK', ProgramBantuanEnum::normalisasi('KIS'));
        $this->assertSame('Program Bantuan Langsung Tunai BLT Dana Desa', ProgramBantuanEnum::normalisasi('blt dana desa'));
    }

    public function test_normalisasi_nama_di_luar_daftar_tetap_dipakai(): void
    {
        $this->assertSame('Bantuan Langsung Tunai 2026 Desa', ProgramBantuanEnum::normalisasi('  Bantuan Langsung   Tunai 2026 Desa  '));
        $this->assertSame('', ProgramBantuanEnum::normalisasi('   '));
        $this->assertSame('Program Desa Mandiri', ProgramBantuanEnum::normalisasi('<b>Program</b> Desa Mandiri'));
    }
}
