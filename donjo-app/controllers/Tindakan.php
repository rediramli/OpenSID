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
 * Hak Cipta 2016 - 2026 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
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
 * KEWAJIBAN APAPUN ATAS PENGGUNAAN ATAU LAINNYA TERKAIT APLIKASI INI.
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2026 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use App\Models\Tindakan as ModelTindakan;
use Carbon\Carbon;
use App\Models\User;
use App\Services\TindakanService;

defined('BASEPATH') || exit('No direct script access allowed');

class Tindakan extends Admin_Controller
{
    public $modul_ini     = 'info-desa';
    public $sub_modul_ini = 'tindakan-hari-ini';
    public $akses_modul   = 'tindakan-hari-ini';

    public function __construct()
    {
        parent::__construct();
        isCan('b');
    }

    public function index()
    {
        app(TindakanService::class)->generasikan();

        $daftar = ModelTindakan::with('pic:id,nama')
            ->orderByRaw("CASE prioritas WHEN 'tinggi' THEN 0 WHEN 'sedang' THEN 1 ELSE 2 END")
            ->orderBy('created_at')
            ->get();

        return view('admin.tindakan.index', [
            'daftar' => $daftar,
            'list_user' => User::where('id_grup', '!=', 0)->orderBy('nama')->get(['id', 'nama']),
            'ringkasan' => [
                'total' => $daftar->where('status', '!=', ModelTindakan::STATUS_SELESAI)->count(),
                'tinggi' => $daftar->where('prioritas', ModelTindakan::PRIORITAS_TINGGI)->where('status', '!=', ModelTindakan::STATUS_SELESAI)->count(),
                'selesai' => $daftar->where('status', ModelTindakan::STATUS_SELESAI)->count(),
            ],
        ]);
    }

    public function tugaskan($id)
    {
        isCan('u');

        $picId = (int) $this->input->post('pic_user_id');
        ModelTindakan::findOrFail($id)->update(['pic_user_id' => $picId ?: null]);

        redirect_with('success', 'PIC tindakan berhasil ditetapkan', 'tindakan');
    }

    public function kerjakan($id)
    {
        isCan('u');

        ModelTindakan::findOrFail($id)->update(['status' => ModelTindakan::STATUS_DIKERJAKAN]);

        redirect_with('success', 'Tindakan ditandai sedang dikerjakan', 'tindakan');
    }

    public function tunda($id)
    {
        isCan('u');

        $hari = max(1, (int) $this->input->post('hari') ?: 3);
        ModelTindakan::findOrFail($id)->update([
            'status' => ModelTindakan::STATUS_DITUNDA,
            'ditunda_sampai' => Carbon::now()->addDays($hari),
        ]);

        redirect_with('success', 'Tindakan ditunda ' . $hari . ' hari', 'tindakan');
    }

    public function selesai($id)
    {
        isCan('u');

        $tindakan = ModelTindakan::findOrFail($id);

        if (app(TindakanService::class)->kondisiMasihAda($tindakan)) {
            redirect_with('error', 'Belum bisa diselesaikan — kondisi di modul sumber masih ada. Selesaikan dulu lewat tombol Kerjakan.', 'tindakan');
        }

        $tindakan->update([
            'status' => ModelTindakan::STATUS_SELESAI,
            'tgl_selesai' => Carbon::now(),
            'diselesaikan_oleh' => ci_auth()->id,
            'ditunda_sampai' => null,
        ]);

        redirect_with('success', 'Tindakan selesai', 'tindakan');
    }
}
