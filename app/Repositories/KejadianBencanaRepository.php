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

namespace App\Repositories;

use Modules\KejadianBencana\Enums\StatusKejadianEnum;
use Modules\KejadianBencana\Models\KejadianBencanaModel;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class KejadianBencanaRepository
{
    /**
     * Daftar kejadian bencana untuk API internal (OpenKab/OpenDK).
     * Secara bawaan hanya kejadian aktif (berlangsung/mereda).
     */
    public function listAktif()
    {
        return QueryBuilder::for(
            KejadianBencanaModel::query()
                ->with(['bantuan'])
                ->whereIn('status', StatusKejadianEnum::aktif())
                ->orderByDesc('updated_at')
        )
            ->allowedFields('*')
            ->allowedFilters([
                AllowedFilter::callback('status', static function ($query, $value) {
                    $query->where('status', $value);
                }),
                AllowedFilter::callback('jenis_bencana', static function ($query, $value) {
                    $query->where('jenis_bencana', $value);
                }),
                // Polling tambahan: hanya kejadian yang berubah sejak waktu tertentu (ISO8601)
                AllowedFilter::callback('sejak', static function ($query, $value) {
                    $query->where('updated_at', '>=', $value);
                }),
            ])
            ->allowedSorts(['created_at', 'updated_at', 'waktu_kejadian', 'id'])
            ->jsonPaginate();
    }

    public static function detail(int $id): ?KejadianBencanaModel
    {
        return KejadianBencanaModel::with(['bantuan', 'riwayat'])->find($id);
    }

    /**
     * Periksa token API secara aman (constant-time). Token kosong selalu ditolak.
     */
    public static function tokenValid(?string $tokenDiberikan, ?string $tokenTersimpan): bool
    {
        if (! $tokenTersimpan || ! $tokenDiberikan) {
            return false;
        }

        return hash_equals($tokenTersimpan, $tokenDiberikan);
    }
}
