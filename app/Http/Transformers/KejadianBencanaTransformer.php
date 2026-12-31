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

namespace App\Http\Transformers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use League\Fractal\TransformerAbstract;
use Modules\KejadianBencana\Models\KejadianBencanaModel;

class KejadianBencanaTransformer extends TransformerAbstract
{
    public function transform(KejadianBencanaModel $kejadian)
    {
        return [
            'id'               => $kejadian->id,
            'config_id'        => $kejadian->config_id,
            'judul'            => $kejadian->judul,
            'jenis_bencana'    => $kejadian->jenis_bencana,
            'jenis_label'      => $kejadian->jenis_label,
            'waktu_kejadian'   => $kejadian->waktu_kejadian?->toIso8601String(),
            'waktu_selesai'    => $kejadian->waktu_selesai?->toIso8601String(),
            'dusun'            => $kejadian->dusun,
            'rw'               => $kejadian->rw,
            'rt'               => $kejadian->rt,
            'alamat'           => $kejadian->alamat,
            'latitude'         => $kejadian->latitude !== null ? (float) $kejadian->latitude : null,
            'longitude'        => $kejadian->longitude !== null ? (float) $kejadian->longitude : null,
            'status'           => $kejadian->status,
            'status_label'     => $kejadian->status_label,
            'keterangan'       => $kejadian->keterangan,
            'dampak' => [
                'jumlah_terdampak' => (int) $kejadian->jumlah_terdampak,
                'korban_meninggal' => (int) $kejadian->korban_meninggal,
                'korban_luka'      => (int) $kejadian->korban_luka,
                'korban_mengungsi' => (int) $kejadian->korban_mengungsi,
                'rumah_rusak'      => (int) $kejadian->rumah_rusak,
                'fasilitas_rusak'  => (int) $kejadian->fasilitas_rusak,
                'jalan_terputus'   => (bool) $kejadian->jalan_terputus,
            ],
            'foto_url'         => $kejadian->foto ? $this->urlAsset($kejadian->foto) : null,
            'sumber_data'      => $kejadian->sumber_data,
            'bantuan'          => $kejadian->relationLoaded('bantuan')
                ? $kejadian->bantuan->map(static fn ($bantuan) => [
                    'id'                => $bantuan->id,
                    'jenis_bantuan'     => $bantuan->jenis_bantuan,
                    'jumlah'            => (float) $bantuan->jumlah,
                    'satuan'            => $bantuan->satuan,
                    'status_penyaluran' => $bantuan->status_penyaluran,
                    'status_label'      => $bantuan->status_label,
                    'keterangan'        => $bantuan->keterangan,
                ])->values()
                : [],
            'riwayat'          => $kejadian->relationLoaded('riwayat')
                ? $kejadian->riwayat->map(static fn ($riwayat) => [
                    'id'               => $riwayat->id,
                    'status'           => $riwayat->status,
                    'status_label'     => $riwayat->status_label,
                    'keterangan'       => $riwayat->keterangan,
                    'jumlah_terdampak' => (int) $riwayat->jumlah_terdampak,
                    'korban_meninggal' => (int) $riwayat->korban_meninggal,
                    'korban_luka'      => (int) $riwayat->korban_luka,
                    'korban_mengungsi' => (int) $riwayat->korban_mengungsi,
                    'foto_url'         => $riwayat->foto ? $this->urlAsset($riwayat->foto) : null,
                    'created_at'       => $riwayat->created_at?->toIso8601String(),
                ])->values()
                : [],
            'created_at'       => $kejadian->created_at?->toIso8601String(),
            'updated_at'       => $kejadian->updated_at?->toIso8601String(),
        ];
    }

    private function urlAsset(?string $foto = ''): string
    {
        return URL::signedRoute('storage.desa', [
            'path'        => (string) Str::of(LOKASI_FOTO_KEJADIAN_BENCANA)->remove('desa/')->append($foto),
            'default'     => 'images/404-image-not-found.jpg',
            'defaultDisk' => 'assets',
        ]);
    }
}
