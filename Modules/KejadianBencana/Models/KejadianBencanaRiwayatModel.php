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

namespace Modules\KejadianBencana\Models;

use App\Models\BaseModel;
use App\Traits\ConfigId;
use Modules\KejadianBencana\Enums\StatusKejadianEnum;

defined('BASEPATH') || exit('No direct script access allowed');

class KejadianBencanaRiwayatModel extends BaseModel
{
    use ConfigId;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'kejadian_bencana_riwayat';

    /**
     * The guarded with the model.
     *
     * @var array
     */
    protected $guarded = [];

    protected $casts = [
        'jumlah_terdampak' => 'integer',
        'korban_meninggal' => 'integer',
        'korban_luka'      => 'integer',
        'korban_mengungsi' => 'integer',
        'rumah_rusak'      => 'integer',
        'fasilitas_rusak'  => 'integer',
        'jalan_terputus'   => 'boolean',
    ];

    protected $appends = [
        'status_label',
        'url_foto',
    ];

    public function getStatusLabelAttribute(): ?string
    {
        return StatusKejadianEnum::valueOf($this->status);
    }

    public function getUrlFotoAttribute(): ?string
    {
        if (empty($this->foto) || ! file_exists(FCPATH . LOKASI_FOTO_KEJADIAN_BENCANA . $this->foto)) {
            return null;
        }

        return base_url(LOKASI_FOTO_KEJADIAN_BENCANA . $this->foto);
    }

    public function kejadian()
    {
        return $this->belongsTo(KejadianBencanaModel::class, 'kejadian_bencana_id');
    }
}
