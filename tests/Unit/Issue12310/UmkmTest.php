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

namespace Tests\Unit\Issue12310;

use App\Enums\BidangUsahaEnum;
use Modules\Lapak\Models\Pelapak;
use Modules\Lapak\Models\Produk;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12310 — direktori UMKM terintegrasi modul Lapak.
 */
class UmkmTest extends TestCase
{
    public function test_kategori_bidang_usaha_terdaftar_dan_berlabel(): void
    {
        $this->assertTrue(BidangUsahaEnum::hasKey(BidangUsahaEnum::MAKANAN_MINUMAN));
        $this->assertTrue(BidangUsahaEnum::hasKey(BidangUsahaEnum::KERAJINAN));
        $this->assertTrue(BidangUsahaEnum::hasKey(BidangUsahaEnum::PERTANIAN));
        $this->assertTrue(BidangUsahaEnum::hasKey(BidangUsahaEnum::JASA));
        $this->assertSame('Makanan & Minuman', BidangUsahaEnum::valueOf(BidangUsahaEnum::MAKANAN_MINUMAN));
        $this->assertFalse(BidangUsahaEnum::hasKey('bidang_tidak_ada'));
        $this->assertNull(BidangUsahaEnum::valueOf('bidang_tidak_ada'));
    }

    public function test_pelapak_menampilkan_nama_usaha_label_bidang_dan_link_wa(): void
    {
        $pelapak = new Pelapak();
        $pelapak->setRawAttributes([
            'nama_usaha'   => 'Warung Ibu Sari',
            'bidang_usaha' => BidangUsahaEnum::MAKANAN_MINUMAN,
            'telepon'      => '081234567890',
        ]);

        $this->assertSame('Warung Ibu Sari', $pelapak->nama_tampil);
        $this->assertSame('Makanan & Minuman', $pelapak->bidang_usaha_label);
        $this->assertStringContainsString('phone=6281234567890', (string) $pelapak->pesan_wa);
        $this->assertStringContainsString('Warung%20Ibu%20Sari', (string) $pelapak->pesan_wa);
    }

    public function test_pelapak_tanpa_telepon_tidak_memiliki_link_wa(): void
    {
        $pelapak = new Pelapak();
        $pelapak->setRawAttributes([
            'nama_usaha'   => 'Toko Kelontong Budi',
            'bidang_usaha' => BidangUsahaEnum::PERDAGANGAN,
            'telepon'      => null,
        ]);

        $this->assertNull($pelapak->pesan_wa);
        $this->assertSame('-', (new Pelapak())->setRawAttributes(['nama_usaha' => '', 'bidang_usaha' => 'tidak-valid'])->bidang_usaha_label);
    }

    public function test_produk_memiliki_cast_stok_dan_is_unggulan(): void
    {
        $model = new Produk();

        $this->assertSame('integer', $model->getCasts()['stok']);
        $this->assertSame('boolean', $model->getCasts()['is_unggulan']);
    }
}
