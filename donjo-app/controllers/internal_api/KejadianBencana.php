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

use App\Http\Transformers\KejadianBencanaTransformer;
use App\Repositories\KejadianBencanaRepository;
use Modules\KejadianBencana\Enums\StatusKejadianEnum;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * API internal kejadian bencana untuk OpenKab/OpenDK (issue #12436).
 *
 * Akses dikendalikan desa melalui pengaturan:
 * - bencana_api_aktif: API boleh diakses atau tidak.
 * - bencana_api_token: token pada header X-Api-Key / Authorization: Bearer.
 */
class KejadianBencana extends Api_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (! (bool) setting('bencana_api_aktif')) {
            json(['message' => 'API kejadian bencana tidak diaktifkan oleh desa.'], 403);
        }

        $tokenDiberikan = $this->input->get_request_header('X-Api-Key')
            ?: trim((string) str_ireplace('Bearer', '', (string) $this->input->get_request_header('Authorization')));

        if (! KejadianBencanaRepository::tokenValid($tokenDiberikan ?: null, setting('bencana_api_token'))) {
            json(['message' => 'Token API tidak valid.'], 401);
        }

        $this->log_request();
    }

    /**
     * Daftar kejadian aktif (berlangsung/mereda), terbaru diperbarui di awal.
     * Filter: status, jenis_bencana, sejak (ISO8601), sort, page.
     */
    public function index()
    {
        $kejadian = new KejadianBencanaRepository();

        return json($this->fractal($kejadian->listAktif(), new KejadianBencanaTransformer(), 'kejadian_bencana'));
    }

    /**
     * Detail satu kejadian beserta bantuan dan riwayat pembaruannya.
     */
    public function detail($id)
    {
        if (! ($kejadian = KejadianBencanaRepository::detail((int) $id))) {
            json(['message' => 'Kejadian bencana tidak ditemukan.'], 404);
        }

        return json($this->fractal($kejadian, new KejadianBencanaTransformer(), 'kejadian_bencana'));
    }
}
