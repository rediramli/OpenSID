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

namespace Tests\Unit\Issue12319;

use App\Enums\LokasiTteEnum;
use App\Enums\TampilTteEnum;
use App\Libraries\TinyMCE\TteLampiran;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12319 — TTE juga untuk lampiran surat.
 */
class TteLampiranTest extends TestCase
{
    public function test_tampil_tte_default_tidak_tersedia(): void
    {
        $this->assertSame(TampilTteEnum::TIDAK, TteLampiran::tampil([]));
        $this->assertFalse(TteLampiran::mendukung(['qr_code_tte' => 1]));
    }

    public function test_daftar_lampiran_tte_dibaca_dari_pengaturan(): void
    {
        $format = ['tte_tampil' => 1, 'lampiran_tte' => 'F-1.15, n-1'];

        $this->assertSame(['F-1.15', 'N-1'], TteLampiran::daftarLampiran($format));
        $this->assertSame(TampilTteEnum::SEMUA_HALAMAN, TteLampiran::tampil($format));
    }

    public function test_penanda_semua_halaman_disisipkan_setiap_page(): void
    {
        $html = '<page size="A4">isi lampiran</page>';
        $hasil = TteLampiran::tambahMarkerHeader($html);

        $this->assertStringContainsString('<page_header>', $hasil);
        $this->assertStringContainsString(TteLampiran::MARKER, $hasil);
        $this->assertStringContainsString('isi lampiran', $hasil);
        $this->assertSame(1, substr_count($hasil, '<page_header>'));
    }

    public function test_penanda_halaman_awal_disisipkan_di_akhir_lampiran(): void
    {
        $html = '<page>isi lampiran</page>';
        $hasil = TteLampiran::tambahMarkerIsi($html);

        $this->assertStringContainsString(TteLampiran::MARKER, $hasil);
        $this->assertStringContainsString('</div></page>', $hasil);
    }

    public function test_lokasi_default_dari_lampiran_tte(): void
    {
        $this->assertSame(LokasiTteEnum::UTAMA, TteLampiran::lokasi(['tte_tampil' => 1]));
        $this->assertSame(LokasiTteEnum::KEDUANYA, TteLampiran::lokasi(['tte_tampil' => 1, 'lampiran_tte' => 'F-1.15']));
        $this->assertSame(LokasiTteEnum::LAMPIRAN, TteLampiran::lokasi(['tte_tampil' => 1, 'tte_lokasi' => 'lampiran']));
        $this->assertSame(LokasiTteEnum::UTAMA, TteLampiran::lokasi(['tte_tampil' => 1, 'tte_lokasi' => 'ngawur']));
        $this->assertSame(LokasiTteEnum::UTAMA, TteLampiran::lokasi([]));
    }

    public function test_tampil_utama_dan_lampiran_mengikuti_lokasi(): void
    {
        $hanyaLampiran = ['tte_tampil' => TampilTteEnum::SEMUA_HALAMAN, 'tte_lokasi' => 'lampiran'];
        $this->assertSame(TampilTteEnum::TIDAK, TteLampiran::tampilUtama($hanyaLampiran));
        $this->assertSame(TampilTteEnum::SEMUA_HALAMAN, TteLampiran::tampilLampiran($hanyaLampiran));

        $hanyaUtama = ['tte_tampil' => TampilTteEnum::SEMUA_HALAMAN, 'tte_lokasi' => 'utama'];
        $this->assertSame(TampilTteEnum::SEMUA_HALAMAN, TteLampiran::tampilUtama($hanyaUtama));
        $this->assertSame(TampilTteEnum::TIDAK, TteLampiran::tampilLampiran($hanyaUtama));

        $keduanya = ['tte_tampil' => TampilTteEnum::HALAMAN_AWAL, 'tte_lokasi' => 'keduanya'];
        $this->assertSame(TampilTteEnum::HALAMAN_AWAL, TteLampiran::tampilUtama($keduanya));
        $this->assertSame(TampilTteEnum::HALAMAN_AWAL, TteLampiran::tampilLampiran($keduanya));
    }

    public function test_surat_utama_tanpa_tte_bila_hanya_lampiran(): void
    {
        $isi = '<p>tanda tangan</p>[qr_bsre]';
        $format = ['tte_tampil' => TampilTteEnum::HALAMAN_AWAL, 'tte_lokasi' => 'lampiran'];

        $this->assertSame('<p>tanda tangan</p>', TteLampiran::siapkanIsiSurat($isi, $format));
    }

    public function test_penanda_surat_utama_dihapus_sesuai_opsi(): void
    {
        $isi = '<p>tanda tangan</p>[qr_bsre]';

        $this->assertSame($isi, TteLampiran::siapkanIsiSurat($isi, []));
        $this->assertSame('<p>tanda tangan</p>', TteLampiran::siapkanIsiSurat($isi, ['tte_tampil' => TampilTteEnum::TIDAK]));
        $this->assertSame($isi, TteLampiran::siapkanIsiSurat($isi, ['tte_tampil' => TampilTteEnum::HALAMAN_AWAL]));
        $this->assertSame('<p>tanda tangan</p>', TteLampiran::siapkanIsiSurat($isi, ['tte_tampil' => TampilTteEnum::SEMUA_HALAMAN]));
    }
}
