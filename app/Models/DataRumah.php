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

use App\Enums\StatusHunianRumahEnum;
use App\Traits\ConfigId;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataRumah extends BaseModel
{
    use ConfigId;

    protected $table = 'data_rumah';

    protected $guarded = [];

    protected $casts = [
        'zoom'         => 'integer',
        'id_wilayah'   => 'integer',
        'id_pemilik'   => 'integer',
        'id_rtm'       => 'integer',
    ];

    protected $appends = [
        'status_label',
        'url_foto',
    ];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(PendudukHidup::class, 'id_pemilik', 'id');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'id_wilayah', 'id');
    }

    public function rtm(): BelongsTo
    {
        return $this->belongsTo(Rtm::class, 'id_rtm', 'id');
    }

    public function scopeStatusHunian($query, ?string $status)
    {
        return $query->when($status !== null && $status !== '', static fn ($query) => $query->where('status_hunian', $status));
    }

    protected function getStatusLabelAttribute(): string
    {
        return (string) (StatusHunianRumahEnum::valueOf($this->status_hunian) ?? $this->status_hunian ?? '-');
    }

    protected function getUrlFotoAttribute(): ?string
    {
        if (empty($this->foto)) {
            return null;
        }

        $lokasi = defined('LOKASI_FOTO_RUMAH') ? LOKASI_FOTO_RUMAH : 'desa/upload/rumah/';

        return base_url($lokasi . 'sedang_' . $this->foto);
    }

    /**
     * Bersihkan dan validasi isian form Data Rumah.
     * Pure (tanpa dependensi framework) agar mudah diuji.
     */
    public static function validasiIsian(array $request): array
    {
        $status = trim((string) ($request['status_hunian'] ?? ''));

        $lat = trim((string) ($request['lat'] ?? ''));
        $lng = trim((string) ($request['lng'] ?? ''));

        return [
            'nomor_rumah'             => trim(strip_tags((string) ($request['nomor_rumah'] ?? ''))) ?: null,
            'alamat'                  => trim(strip_tags((string) ($request['alamat'] ?? ''))) ?: null,
            'id_wilayah'              => ! empty($request['id_wilayah']) ? (int) $request['id_wilayah'] : null,
            'status_hunian'           => StatusHunianRumahEnum::hasKey($status) ? $status : StatusHunianRumahEnum::BERPENGHUNI,
            'id_pemilik'              => ! empty($request['id_pemilik']) ? (int) $request['id_pemilik'] : null,
            'nama_penanggung_jawab'   => trim(strip_tags((string) ($request['nama_penanggung_jawab'] ?? ''))) ?: null,
            'telepon_penanggung_jawab' => trim(strip_tags((string) ($request['telepon_penanggung_jawab'] ?? ''))) ?: null,
            'id_rtm'                  => ! empty($request['id_rtm']) ? (int) $request['id_rtm'] : null,
            'lat'                     => is_numeric($lat) ? $lat : null,
            'lng'                     => is_numeric($lng) ? $lng : null,
            'zoom'                    => isset($request['zoom']) && is_numeric($request['zoom']) ? (int) $request['zoom'] : 10,
            'keterangan'              => trim(strip_tags((string) ($request['keterangan'] ?? ''))) ?: null,
        ];
    }
}
