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

defined('BASEPATH') || exit('No direct script access allowed');

use App\Enums\BidangUsahaEnum;
use Modules\Lapak\Models\Pelapak;

class Umkm extends Web_Controller
{
    public function index()
    {
        $bidang = trim((string) request('bidang_usaha'));
        $search  = trim((string) request('search'));

        $query = Pelapak::listPelapak()
            ->where('pelapak.status', 1)
            ->when($bidang !== '', static function ($query) use ($bidang): void {
                $query->where('pelapak.bidang_usaha', $bidang);
            })
            ->when($search !== '', static function ($query) use ($search): void {
                $query->where(static function ($query) use ($search): void {
                    $query->where('pelapak.nama_usaha', 'like', "%{$search}%")
                        ->orWhere('pelapak.alamat', 'like', "%{$search}%")
                        ->orWhere('pelapak.deskripsi', 'like', "%{$search}%")
                        ->orWhere('pelapak.telepon', 'like', "%{$search}%");
                });
            });

        $umkm = $query->get()
            ->map(static function ($row): array {
                $nama = trim((string) ($row->nama_usaha ?? ''));
                if ($nama === '') {
                    $nama = trim((string) ($row->pelapak ?? ''));
                }
                if ($nama === '') {
                    $nama = 'UMKM';
                }

                $lat = (isset($row->lat) && is_numeric($row->lat)) ? (float) $row->lat : null;
                $lng = (isset($row->lng) && is_numeric($row->lng)) ? (float) $row->lng : null;

                $data = [
                    'id'       => $row->id,
                    'nama'     => $nama,
                    'pemilik'  => trim((string) ($row->pelapak ?? 'Admin')),
                    'bidang'   => BidangUsahaEnum::valueOf($row->bidang_usaha) ?? '-',
                    'alamat'   => trim((string) ($row->alamat ?? '')) ?: '-',
                    'jam'      => trim((string) ($row->jam_operasional ?? '')) ?: '-',
                    'deskripsi'=> trim((string) ($row->deskripsi ?? '')) ?: '-',
                    'telepon' => trim((string) ($row->telepon ?? '')) ?: null,
                    'jumlah_produk' => (int) ($row->jumlah ?? 0),
                    'lat'      => $lat,
                    'lng'      => $lng,
                ];

                if ($data['telepon'] !== null && function_exists('format_telpon')) {
                    $data['pesan_wa'] = 'https://api.whatsapp.com/send?phone=' . format_telpon($data['telepon']) . '&text=' . rawurlencode('Halo, saya ingin bertanya tentang UMKM ' . $data['nama'] . '.');
                }

                return $data;
            });

        $lokasi = [];

        foreach ($umkm as $u) {
            if ($u['lat'] !== null && $u['lng'] !== null) {
                $lokasi[] = [
                    'nama' => $u['nama'],
                    'lat'  => (float) $u['lat'],
                    'lng'  => (float) $u['lng'],
                ];
            }
        }

        $data['umkm']        = $umkm;
        $data['bidang_usaha'] = BidangUsahaEnum::all();
        $data['lokasi']      = $lokasi;

        return view('theme::partials.umkm.index', $data);
    }
}
