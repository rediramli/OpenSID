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

namespace App\Models;

use App\Traits\ConfigId;
use Carbon\Carbon;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Tindakan yang perlu perhatian pemerintah desa (menu Tindakan Hari Ini).
 * Baris dibuat oleh TindakanService dari kondisi modul sumber; selesai
 * hanya bila kondisi sumbernya sudah tidak ada lagi.
 */
class Tindakan extends BaseModel
{
    use ConfigId;

    public const JENIS_SURAT = 'surat_menunggu';
    public const JENIS_DTKS = 'dtks_draft_macet';
    public const JENIS_AGENDA = 'agenda_hari_ini';
    public const JENIS_TAMU = 'tamu_baru';

    public const STATUS_BARU = 'baru';
    public const STATUS_DIKERJAKAN = 'dikerjakan';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITUNDA = 'ditunda';

    public const PRIORITAS_TINGGI = 'tinggi';
    public const PRIORITAS_SEDANG = 'sedang';
    public const PRIORITAS_RENDAH = 'rendah';

    protected $table = 'tindakan';

    protected $fillable = [
        'config_id',
        'jenis',
        'judul',
        'deskripsi',
        'prioritas',
        'pic_user_id',
        'referensi_id',
        'url',
        'status',
        'ditunda_sampai',
        'tgl_selesai',
        'diselesaikan_oleh',
    ];

    protected $casts = [
        'pic_user_id'       => 'integer',
        'referensi_id'      => 'integer',
        'ditunda_sampai'    => 'datetime',
        'tgl_selesai'       => 'datetime',
        'diselesaikan_oleh' => 'integer',
    ];

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_user_id', 'id');
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status', [self::STATUS_BARU, self::STATUS_DIKERJAKAN, self::STATUS_DITUNDA])
            ->where(static function ($query): void {
                $query->whereNull('ditunda_sampai')->orWhere('ditunda_sampai', '<=', Carbon::now());
            });
    }
}
