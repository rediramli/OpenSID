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

namespace App\Services;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Perhitungan rekap perencanaan keuangan desa.
 *
 * Dipisahkan dari controller agar mudah diuji dan dipakai ulang untuk
 * Matriks RKPDes, ekspor CSV, dan tampilan publik.
 */
class KeuanganPerencanaanService
{
    /**
     * Hitung rekap usulan per bidang dan per sumber dana.
     *
     * @param array $usulan daftar usulan (bidang, sumber_dana, perkiraan_biaya)
     * @param array $pagu   pagu indikatif, format [sumber_dana => nominal]
     */
    public static function rekap(array $usulan, array $pagu = []): array
    {
        $perBidang = [];
        $perSumber = [];
        $totalUsulan = 0;

        foreach ($usulan as $item) {
            $bidang = (int) ($item['bidang'] ?? 0);
            $sumber = (string) ($item['sumber_dana'] ?? '');
            $biaya  = (int) ($item['perkiraan_biaya'] ?? 0);

            if (! isset($perBidang[$bidang])) {
                $perBidang[$bidang] = ['jumlah' => 0, 'total' => 0];
            }
            if (! isset($perSumber[$sumber])) {
                $perSumber[$sumber] = ['jumlah' => 0, 'total' => 0];
            }

            $perBidang[$bidang]['jumlah']++;
            $perBidang[$bidang]['total'] += $biaya;
            $perSumber[$sumber]['jumlah']++;
            $perSumber[$sumber]['total'] += $biaya;
            $totalUsulan += $biaya;
        }

        ksort($perBidang);
        ksort($perSumber);

        $totalPagu = 0;
        foreach ($pagu as $nominal) {
            $totalPagu += (int) $nominal;
        }

        return [
            'bidang'       => $perBidang,
            'sumber_dana'  => $perSumber,
            'total_usulan' => $totalUsulan,
            'total_pagu'   => $totalPagu,
            'selisih'      => $totalPagu - $totalUsulan,
        ];
    }
}
