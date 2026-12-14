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

namespace App\Enums;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Daftar baku program bantuan nasional (selaras DTSEN/SIKS-NG/Kemensos).
 * Dipakai sebagai pilihan pada form Program Bantuan agar penamaan seragam
 * (OpenSID/OpenSID#11169).
 */
class ProgramBantuanEnum extends BaseEnum
{
    public const PKH              = 'pkh';
    public const BPNT             = 'bpnt';
    public const PBI_JK           = 'pbi_jk';
    public const KIP              = 'kip';
    public const BLT_DANA_DESA    = 'blt_dana_desa';
    public const BANTUAN_BERAS    = 'bantuan_beras';
    public const ATENSI           = 'atensi';

    /**
     * Override method all()
     */
    public static function all(): array
    {
        return [
            self::PKH           => 'Program Keluarga Harapan PKH',
            self::BPNT          => 'Program Bantuan Sosial Sembako/BPNT',
            self::PBI_JK        => 'Penerima Bantuan Iuran Jaminan Kesehatan PBI JK',
            self::KIP           => 'Kartu Indonesia Pintar KIP',
            self::BLT_DANA_DESA => 'Program Bantuan Langsung Tunai BLT Dana Desa',
            self::BANTUAN_BERAS => 'Bantuan Pangan Beras',
            self::ATENSI        => 'Asistensi Rehabilitasi Sosial ATENSI',
        ];
    }

    /**
     * Nama panggilan yang umum dipakai operator untuk program baku.
     */
    private static function alias(): array
    {
        return [
            self::PKH           => ['pkh', 'program keluarga harapan', 'program keluarga harapan (pkh)'],
            self::BPNT          => ['bpnt', 'sembako', 'bantuan pangan non tunai', 'bantuan sosial sembako/bpnt', 'program bantuan sosial sembako/bpnt', 'bantuan pangan'],
            self::PBI_JK        => ['pbi', 'pbi jk', 'kis', 'kartu indonesia sehat', 'penerima bantuan iuran jaminan kesehatan (pbi jk)', 'penerima bantuan iuran jaminan kesehatan'],
            self::KIP           => ['kip', 'kartu indonesia pintar', 'kartu indonesia pintar (kip)'],
            self::BLT_DANA_DESA => ['blt', 'blt dana desa', 'blt dd', 'bantuan langsung tunai dana desa', 'program bantuan langsung tunai (blt) dana desa', 'bantuan langsung tunai'],
            self::BANTUAN_BERAS => ['beras', 'bantuan beras', 'bantuan pangan beras', 'cadangan pangan'],
            self::ATENSI        => ['atensi', 'asistensi rehabilitasi sosial', 'asistensi rehabilitasi sosial (atensi)'],
        ];
    }

    /**
     * Kembalikan nama baku bila nama yang diketik operator dikenal
     * (berdasarkan kode, label, atau alias umum); selain itu kembalikan
     * nama asli yang sudah dibersihkan.
     */
    public static function normalisasi(string $nama): string
    {
        $bersih = trim((string) preg_replace('/\s+/', ' ', strip_tags($nama)));

        if ($bersih === '') {
            return $bersih;
        }

        $kunci = strtolower($bersih);

        foreach (self::all() as $kode => $label) {
            $semua = array_merge(
                [$kode, strtolower($label)],
                self::alias()[$kode] ?? []
            );

            if (in_array($kunci, $semua, true)) {
                return $label;
            }
        }

        return $bersih;
    }
}
