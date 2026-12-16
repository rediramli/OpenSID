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

namespace App\Libraries\TinyMCE;

use App\Enums\LokasiTteEnum;
use App\Enums\TampilTteEnum;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Utilitas untuk menerapkan TTE pada lampiran surat.
 *
 * Lampiran dicetak sebagai PDF tersendiri sebelum digabung dengan surat utama.
 * Penanda koordinat '#' (TinyMCE::TAG_TTE) yang sama dengan surat utama
 * ditambahkan ke lampiran yang dipilih agar BSrE dapat menempatkan TTE.
 */
class TteLampiran
{
    public const MARKER = '#';

    /** Daftar kode lampiran (huruf besar) yang akan di-TTE. */
    public static function daftarLampiran($formatSurat): array
    {
        $nilai = $formatSurat['lampiran_tte'] ?? '';

        return array_values(array_filter(array_map(
            static fn ($item): string => strtoupper(trim((string) $item)),
            explode(',', (string) $nilai)
        )));
    }

    /** Apakah format surat mendukung pengaturan TTE lampiran (kolom sudah ada). */
    public static function mendukung($formatSurat): bool
    {
        $atribut = (is_object($formatSurat) && method_exists($formatSurat, 'getAttributes'))
            ? $formatSurat->getAttributes()
            : (array) $formatSurat;

        return array_key_exists('tte_tampil', $atribut);
    }

    /** Opsi tampilan TTE yang valid untuk format surat. */
    public static function tampil($formatSurat): int
    {
        if (! self::mendukung($formatSurat)) {
            return TampilTteEnum::TIDAK;
        }

        $tampil = (int) ($formatSurat['tte_tampil'] ?? TampilTteEnum::TIDAK);

        return in_array($tampil, array_keys(TampilTteEnum::all()), true)
            ? $tampil
            : TampilTteEnum::TIDAK;
    }

    /** Lokasi TTE yang dipilih untuk format surat ini. */
    public static function lokasi($formatSurat): string
    {
        if (! self::mendukung($formatSurat)) {
            return LokasiTteEnum::UTAMA;
        }

        $lokasi = (string) ($formatSurat['tte_lokasi'] ?? '');

        if (in_array($lokasi, array_keys(LokasiTteEnum::all()), true)) {
            return $lokasi;
        }

        // Format lama yang lampirannya sudah di-TTE dianggap keduanya.
        return self::daftarLampiran($formatSurat) !== [] ? LokasiTteEnum::KEDUANYA : LokasiTteEnum::UTAMA;
    }

    /** Opsi tampilan TTE khusus surat utama (tidak tampil bila hanya lampiran). */
    public static function tampilUtama($formatSurat): int
    {
        return self::lokasi($formatSurat) === LokasiTteEnum::LAMPIRAN
            ? TampilTteEnum::TIDAK
            : self::tampil($formatSurat);
    }

    /** Opsi tampilan TTE khusus lampiran (tidak tampil bila hanya surat utama). */
    public static function tampilLampiran($formatSurat): int
    {
        return self::lokasi($formatSurat) === LokasiTteEnum::UTAMA
            ? TampilTteEnum::TIDAK
            : self::tampil($formatSurat);
    }

    public static function gunakanTte($formatSurat, string $lampiran): bool
    {
        if (! function_exists('setting') || setting('tte') != 1) {
            return false;
        }

        if (self::lokasi($formatSurat) === LokasiTteEnum::UTAMA) {
            return false;
        }

        return in_array(strtoupper($lampiran), self::daftarLampiran($formatSurat), true);
    }

    public static function markerHtml(): string
    {
        return '<div class="tte-marker" style="text-align:right;font-size:9pt;">' . self::MARKER . '</div>';
    }

    /** Sisipkan penanda TTE ke page_header html2pdf agar muncul di setiap halaman. */
    public static function tambahMarkerHeader(string $html): string
    {
        $header = '<page_header>' . self::markerHtml() . '</page_header>';

        if (stripos($html, '<page_header') !== false) {
            return preg_replace('/<\/page_header>/i', self::markerHtml() . '</page_header>', $html, 1);
        }

        if (preg_match('/<page\b[^>]*>/i', $html, $matches, PREG_OFFSET_CAPTURE)) {
            $posisi = $matches[0][1] + strlen($matches[0][0]);

            return substr($html, 0, $posisi) . $header . substr($html, $posisi);
        }

        return '<page>' . $header . $html . '</page>';
    }

    /** Sisipkan penanda TTE di akhir halaman (halaman awal lampiran). */
    public static function tambahMarkerIsi(string $html): string
    {
        $marker = self::markerHtml();

        if (stripos($html, '</page>') !== false) {
            return preg_replace('/<\/page>/i', $marker . '</page>', $html, 1);
        }

        return $html . $marker;
    }

    /** Sesuaikan penanda TTE surat utama sesuai opsi tampilan. */
    public static function siapkanIsiSurat(string $isi, $formatSurat): string
    {
        if (! self::mendukung($formatSurat)) {
            return $isi;
        }

        $tampil = self::tampilUtama($formatSurat);

        if ($tampil === TampilTteEnum::TIDAK || $tampil === TampilTteEnum::SEMUA_HALAMAN) {
            return str_replace('[qr_bsre]', '', $isi);
        }

        return $isi;
    }
}
