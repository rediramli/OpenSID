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

namespace Tests\Unit\Issue12308;

use App\Enums\BidangBelanjaEnum;
use App\Enums\StatusUsulanEnum;
use App\Enums\SumberDanaPerencanaanEnum;
use App\Services\KeuanganPerencanaanService;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12308 — Modul Keuangan: Perencanaan hingga Pra-Penganggaran.
 */
class KeuanganPerencanaanTest extends TestCase
{
    public function test_enum_bidang_dan_status_tersedia(): void
    {
        $this->assertCount(5, BidangBelanjaEnum::all());
        $this->assertSame('Diterima', StatusUsulanEnum::valueOf(StatusUsulanEnum::DITERIMA));
        $this->assertTrue(SumberDanaPerencanaanEnum::hasKey(SumberDanaPerencanaanEnum::DANA_DESA));
    }

    public function test_rekap_menghitung_per_bidang_dan_sumber_dana(): void
    {
        $usulan = [
            ['bidang' => 2, 'sumber_dana' => 'dana_desa', 'perkiraan_biaya' => 1000000],
            ['bidang' => 2, 'sumber_dana' => 'add', 'perkiraan_biaya' => 500000],
            ['bidang' => 4, 'sumber_dana' => 'dana_desa', 'perkiraan_biaya' => 250000],
        ];

        $rekap = KeuanganPerencanaanService::rekap($usulan, [
            'dana_desa' => 2000000,
            'add'       => 750000,
        ]);

        $this->assertSame(1750000, $rekap['total_usulan']);
        $this->assertSame(2750000, $rekap['total_pagu']);
        $this->assertSame(1000000, $rekap['selisih']);
        $this->assertSame(2, $rekap['bidang'][2]['jumlah']);
        $this->assertSame(1500000, $rekap['bidang'][2]['total']);
        $this->assertSame(1250000, $rekap['sumber_dana']['dana_desa']['total']);
    }

    public function test_rekap_kosong_tidak_error(): void
    {
        $rekap = KeuanganPerencanaanService::rekap([], []);

        $this->assertSame(0, $rekap['total_usulan']);
        $this->assertSame(0, $rekap['total_pagu']);
        $this->assertSame(0, $rekap['selisih']);
        $this->assertSame([], $rekap['bidang']);
    }
}
