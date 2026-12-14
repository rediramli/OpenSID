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

namespace Tests\Unit\Issue11050;

use App\Enums\StatusHunianRumahEnum;
use App\Models\DataRumah;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #11050 — Entitas Data Rumah/Bangunan permukiman desa.
 */
class DataRumahTest extends TestCase
{
    public function test_kategori_status_hunian_terdaftar_dan_berlabel(): void
    {
        $this->assertTrue(StatusHunianRumahEnum::hasKey(StatusHunianRumahEnum::BERPENGHUNI));
        $this->assertTrue(StatusHunianRumahEnum::hasKey(StatusHunianRumahEnum::KOSONG_SEMENTARA));
        $this->assertTrue(StatusHunianRumahEnum::hasKey(StatusHunianRumahEnum::KOSONG_PERMANEN));
        $this->assertTrue(StatusHunianRumahEnum::hasKey(StatusHunianRumahEnum::RUSAK_TIDAK_LAYAK));
        $this->assertSame('Rusak / Tidak Layak Huni', StatusHunianRumahEnum::valueOf(StatusHunianRumahEnum::RUSAK_TIDAK_LAYAK));
        $this->assertFalse(StatusHunianRumahEnum::hasKey('dihuni'));
    }

    public function test_validasi_isian_membersihkan_dan_memvalidasi_status(): void
    {
        $hasil = DataRumah::validasiIsian([
            'nomor_rumah' => ' <b>12</b> ',
            'alamat' => ' Jl. <script>alert(1)</script>Merdeka ',
            'id_wilayah' => '7',
            'status_hunian' => 'kosong_permanen',
            'id_pemilik' => '',
            'nama_penanggung_jawab' => ' <i>Pemilik Luar</i> ',
            'telepon_penanggung_jawab' => '081234567890',
            'id_rtm' => '3',
            'lat' => '-6.175',
            'lng' => '106.827',
            'zoom' => '15',
            'keterangan' => ' Rumah warisan belum ditempati ',
        ]);

        $this->assertSame('12', $hasil['nomor_rumah']);
        $this->assertSame('Jl. alert(1)Merdeka', $hasil['alamat']);
        $this->assertSame(7, $hasil['id_wilayah']);
        $this->assertSame('kosong_permanen', $hasil['status_hunian']);
        $this->assertNull($hasil['id_pemilik']);
        $this->assertSame('Pemilik Luar', $hasil['nama_penanggung_jawab']);
        $this->assertSame(3, $hasil['id_rtm']);
        $this->assertSame('-6.175', $hasil['lat']);
        $this->assertSame(15, $hasil['zoom']);
    }

    public function test_validasi_isian_status_tidak_valid_jatuh_ke_berpenghuni_dan_koordinat_non_numeric_dikosongkan(): void
    {
        $hasil = DataRumah::validasiIsian([
            'status_hunian' => 'ngawur',
            'lat' => 'bukan-angka',
            'lng' => '',
        ]);

        $this->assertSame(StatusHunianRumahEnum::BERPENGHUNI, $hasil['status_hunian']);
        $this->assertNull($hasil['lat']);
        $this->assertNull($hasil['lng']);
        $this->assertSame(10, $hasil['zoom']);
    }

    public function test_model_memakai_tabel_data_rumah_dan_label_status(): void
    {
        $model = new DataRumah();
        $model->setRawAttributes(['status_hunian' => StatusHunianRumahEnum::KOSONG_SEMENTARA]);

        $this->assertSame('data_rumah', $model->getTable());
        $this->assertSame([], $model->getGuarded());
        $this->assertSame('Kosong Sementara', $model->status_label);
    }
}
