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

    public function test_penanda_surat_utama_dihapus_sesuai_opsi(): void
    {
        $isi = '<p>tanda tangan</p>[qr_bsre]';

        $this->assertSame($isi, TteLampiran::siapkanIsiSurat($isi, []));
        $this->assertSame('<p>tanda tangan</p>', TteLampiran::siapkanIsiSurat($isi, ['tte_tampil' => TampilTteEnum::TIDAK]));
        $this->assertSame($isi, TteLampiran::siapkanIsiSurat($isi, ['tte_tampil' => TampilTteEnum::HALAMAN_AWAL]));
        $this->assertSame('<p>tanda tangan</p>', TteLampiran::siapkanIsiSurat($isi, ['tte_tampil' => TampilTteEnum::SEMUA_HALAMAN]));
    }
}
