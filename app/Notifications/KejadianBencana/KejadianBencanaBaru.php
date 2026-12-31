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

namespace App\Notifications\KejadianBencana;

use App\Notifications\BaseNotification;
use Modules\KejadianBencana\Enums\JenisBencanaEnum;
use Modules\KejadianBencana\Models\KejadianBencanaModel;

class KejadianBencanaBaru extends BaseNotification
{
    public function __construct(private KejadianBencanaModel $kejadian)
    {
    }

    public function getNotificationSlug(): string
    {
        return 'kejadian_bencana';
    }

    public function getTitle(): string
    {
        return 'Kejadian Bencana';
    }

    public function getMessage(): string
    {
        $jenis = JenisBencanaEnum::valueOf($this->kejadian->jenis_bencana) ?? $this->kejadian->jenis_bencana;

        return "Kejadian bencana baru ({$jenis}) berstatus berlangsung: {$this->kejadian->judul}";
    }

    public function getUrl(): string
    {
        return ci_route('kejadian_bencana.detail', $this->kejadian->id);
    }

    public function getData(): array
    {
        return [
            'kejadian_id'   => $this->kejadian->id,
            'judul'         => $this->kejadian->judul,
            'jenis_bencana' => $this->kejadian->jenis_bencana,
            'status'        => $this->kejadian->status,
        ];
    }
}
