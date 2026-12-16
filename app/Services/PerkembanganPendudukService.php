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

use App\Repositories\LaporanPendudukRepository;
use Illuminate\Support\Carbon;

/**
 * Seri perkembangan penduduk per bulan untuk rentang periode pilihan
 * (OpenSID/OpenSID#12091).
 *
 * Baris Jumlah memakai aturan dari issue: kolom Lahir, Datang, Meninggal,
 * Pindah, Hilang, dan Perubahan dijumlahkan seluruh bulan di periode.
 * Kolom Awal dan Akhir TIDAK dijumlahkan supaya tidak berlipat: Awal diisi
 * penduduk awal bulan pertama, Akhir diisi penduduk akhir bulan terakhir.
 * Contoh pilih Maret sampai Agustus: Jumlah kolom Awal = awal Maret,
 * kolom Akhir = akhir Agustus.
 */
class PerkembanganPendudukService
{
    /** Kategori penduduk hitungan total. KK dikecualikan agar tidak dobel. */
    private const KATEGORI = ['WNI_L', 'WNI_P', 'WNA_L', 'WNA_P'];

    /** Batas bulan dalam satu periode supaya halaman tidak berat. */
    private const MAKS_BULAN = 120;

    /**
     * Petakan keluaran LaporanPendudukRepository::dataPenduduk()
     * menjadi satu baris total semua penduduk.
     *
     * @return array{awal:int, lahir:int, datang:int, meninggal:int, pindah:int, hilang:int, akhir:int, perubahan:int}
     */
    public static function ringkasanDariLaporan(array $laporan): array
    {
        $jumlah = static function (string $kunci) use ($laporan): int {
            $total = 0;
            foreach (self::KATEGORI as $kategori) {
                $total += (int) ($laporan[$kunci][$kategori] ?? 0);
            }

            return $total;
        };

        $lahir     = $jumlah('kelahiran');
        $datang    = $jumlah('pendatang');
        $meninggal = $jumlah('kematian');
        $pindah    = $jumlah('pindah');
        $hilang    = $jumlah('hilang');

        return [
            'awal'      => $jumlah('penduduk_awal'),
            'lahir'     => $lahir,
            'datang'    => $datang,
            'meninggal' => $meninggal,
            'pindah'    => $pindah,
            'hilang'    => $hilang,
            'akhir'     => $jumlah('penduduk_akhir'),
            'perubahan' => $lahir + $datang - $meninggal - $pindah - $hilang,
        ];
    }

    /**
     * Hitung baris Jumlah dari baris-baris periode.
     * Awal = awal baris pertama, Akhir = akhir baris terakhir,
     * kolom mutasi dan perubahan = jumlah semua baris.
     *
     * @param  array<int, array<string, int|string>>  $baris
     * @return array{awal:int, lahir:int, datang:int, meninggal:int, pindah:int, hilang:int, akhir:int, perubahan:int}
     */
    public static function totalPeriode(array $baris): array
    {
        $total = [
            'awal'      => 0,
            'lahir'     => 0,
            'datang'    => 0,
            'meninggal' => 0,
            'pindah'    => 0,
            'hilang'    => 0,
            'akhir'     => 0,
            'perubahan' => 0,
        ];

        if ($baris === []) {
            return $total;
        }

        $total['awal']  = (int) ($baris[array_key_first($baris)]['awal'] ?? 0);
        $total['akhir'] = (int) ($baris[array_key_last($baris)]['akhir'] ?? 0);

        foreach ($baris as $item) {
            foreach (['lahir', 'datang', 'meninggal', 'pindah', 'hilang', 'perubahan'] as $kolom) {
                $total[$kolom] += (int) ($item[$kolom] ?? 0);
            }
        }

        return $total;
    }

    /**
     * Bangun seri bulanan untuk rentang bulanMulai sampai bulanSelesai.
     *
     * @param  null|callable(int, int): array  $sumber  Sumber data per bulan (tahun, bulan), untuk pengujian.
     * @return array{baris: array<int, array<string, mixed>>, total: array<string, int>}
     */
    public static function seriPeriode(int $bulanMulai, int $tahunMulai, int $bulanSelesai, int $tahunSelesai, ?callable $sumber = null): array
    {
        $awal  = Carbon::create($tahunMulai, max(1, min(12, $bulanMulai)), 1)->startOfMonth();
        $akhir = Carbon::create($tahunSelesai, max(1, min(12, $bulanSelesai)), 1)->startOfMonth();

        if ($akhir->lt($awal)) {
            $akhir = $awal->copy();
        }

        if ($awal->diffInMonths($akhir) >= self::MAKS_BULAN) {
            $akhir = $awal->copy()->addMonths(self::MAKS_BULAN - 1);
        }

        $sumber ??= static fn (int $tahun, int $bulan): array => self::ringkasanDariLaporan(
            LaporanPendudukRepository::dataPenduduk($tahun, $bulan)
        );

        $baris = [];
        $jalan = $awal->copy();

        while ($jalan->lte($akhir)) {
            $row = $sumber((int) $jalan->format('Y'), (int) $jalan->format('n'));
            $row['bulan']   = (int) $jalan->format('n');
            $row['tahun']   = (int) $jalan->format('Y');
            $row['periode'] = function_exists('getBulan')
                ? getBulan((int) $jalan->format('n')) . ' ' . $jalan->format('Y')
                : $jalan->format('F Y');

            $baris[] = $row;
            $jalan->addMonth();
        }

        return [
            'baris' => $baris,
            'total' => self::totalPeriode($baris),
        ];
    }
}
