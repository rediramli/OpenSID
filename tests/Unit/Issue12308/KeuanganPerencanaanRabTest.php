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

use App\Models\KeuanganPerencanaanRab;
use App\Models\KeuanganPerencanaanUsulan;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12308 — RAB mandiri per usulan perencanaan.
 */
class KeuanganPerencanaanRabTest extends TestCase
{
    public function test_hitung_jumlah_volume_kali_harga_satuan(): void
    {
        $this->assertSame(1500000, KeuanganPerencanaanRab::hitungJumlah(10, 150000));
        $this->assertSame(750000, KeuanganPerencanaanRab::hitungJumlah(2.5, 300000));
        $this->assertSame(0, KeuanganPerencanaanRab::hitungJumlah(0, 300000));
    }

    public function test_model_rab_memakai_tabel_dan_cast_benar(): void
    {
        $model = new KeuanganPerencanaanRab();

        $this->assertSame('keuangan_perencanaan_rab', $model->getTable());
        $this->assertContains('uraian', $model->getFillable());
        $this->assertContains('usulan_id', $model->getFillable());
        $this->assertSame('integer', $model->getCasts()['jumlah']);
        $this->assertSame('float', $model->getCasts()['volume']);
    }

    public function test_usulan_memiliki_relasi_rab(): void
    {
        $this->assertTrue(method_exists(KeuanganPerencanaanUsulan::class, 'rab'));
    }
}
