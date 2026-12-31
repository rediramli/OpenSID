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
 * Dengan ini diberikan izin, secara gratis, kepada siapa pun yang mendapatkan salinan
 * dari perangkat lunak ini dan file dokumentasi terkait ("Aplikasi Ini"), untuk diperlakukan
 * tanpa batasan, termasuk hak untuk menggunakan, menyalin, mengubah dan/atau mendistribusikan,
 * asal tunduk pada syarat berikut:
 *
 * Pemberitahuan hak cipta di atas dan pemberitahuan izin ini harus disertakan dalam
 * setiap salinan atau bagian penting Aplikasi Ini. Barang siapa yang menghapus atau menghilangkan
 * pemberitahuan ini melanggar ketentuan lisensi Aplikasi Ini.
 *
 * PERANGKAT LUNAK INI DISEDIAKAN "SEBAGAIMANA ADANYA", TANPA JAMINAN APA PUN, BAIK TERSURAT MAUPUN
 * TERSIRAT. PENULIS ATAU PEMEGANG HAK CIPTA SAMA SEKALI TIDAK BERTANGGUNG JAWAB ATAS KLAIM, KERUSAKAN ATAU
 * KEWAJIBAN APAPUN ATAS PENGGUNAAN ATAU LAINNYA TERKAIT APLIKASI INI.
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

namespace Tests\Unit\Issue12436;

use App\Repositories\KejadianBencanaRepository;
use Modules\KejadianBencana\Enums\JenisBencanaEnum;
use Modules\KejadianBencana\Enums\StatusKejadianEnum;
use Modules\KejadianBencana\Enums\StatusPenyaluranEnum;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__ . '/../../..');

class KejadianBencanaEnumTest extends TestCase
{
    public function test_jenis_bencana_labels(): void
    {
        $this->assertSame('Banjir', JenisBencanaEnum::valueOf(JenisBencanaEnum::BANJIR));
        $this->assertSame('Tanah Longsor', JenisBencanaEnum::valueOf(JenisBencanaEnum::TANAH_LONGSOR));
        $this->assertTrue(JenisBencanaEnum::hasKey(JenisBencanaEnum::GEMPA));
        $this->assertFalse(JenisBencanaEnum::hasKey('tidak-ada'));
        $this->assertCount(6, JenisBencanaEnum::all());
    }

    public function test_status_kejadian_aktif(): void
    {
        $this->assertSame(
            [StatusKejadianEnum::BERLANGSUNG, StatusKejadianEnum::MEREDA],
            StatusKejadianEnum::aktif()
        );
        $this->assertSame('Sedang Berlangsung', StatusKejadianEnum::valueOf(StatusKejadianEnum::BERLANGSUNG));
        $this->assertSame('Selesai', StatusKejadianEnum::valueOf(StatusKejadianEnum::SELESAI));
    }

    public function test_status_penyaluran_labels(): void
    {
        $this->assertSame('Tersalurkan', StatusPenyaluranEnum::valueOf(StatusPenyaluranEnum::TERSALURKAN));
        $this->assertCount(4, StatusPenyaluranEnum::all());
    }

    public function test_token_api_validation(): void
    {
        $this->assertTrue(KejadianBencanaRepository::tokenValid('rahasia-desa', 'rahasia-desa'));
        $this->assertFalse(KejadianBencanaRepository::tokenValid('salah', 'rahasia-desa'));
        $this->assertFalse(KejadianBencanaRepository::tokenValid('rahasia-desa', null));
        $this->assertFalse(KejadianBencanaRepository::tokenValid('rahasia-desa', ''));
        $this->assertFalse(KejadianBencanaRepository::tokenValid(null, 'rahasia-desa'));
        $this->assertFalse(KejadianBencanaRepository::tokenValid('', ''));
    }
}
