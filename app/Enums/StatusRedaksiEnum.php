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
 * Status alur penerbitan artikel oleh Tim Redaksi (OpenSID/OpenSID#12311):
 * Draf -> Diperiksa Editor -> Disetujui -> Terbit.
 * Hanya status Terbit yang aktif (enabled = 1) di website.
 */
class StatusRedaksiEnum extends BaseEnum
{
    public const DRAF             = 'draf';
    public const DIPERIKSA_EDITOR = 'diperiksa_editor';
    public const DISETUJUI        = 'disetujui';
    public const TERBIT           = 'terbit';

    /**
     * Override method all()
     */
    public static function all(): array
    {
        return [
            self::DRAF             => 'Draf',
            self::DIPERIKSA_EDITOR => 'Diperiksa Editor',
            self::DISETUJUI        => 'Disetujui',
            self::TERBIT           => 'Terbit',
        ];
    }

    /**
     * Nilai kolom `enabled` artikel lama untuk status redaksi tertentu.
     */
    public static function enabledUntuk(string $status): int
    {
        return $status === self::TERBIT ? 1 : 0;
    }

    /**
     * Status redaksi awal dari nilai enabled lama.
     */
    public static function dariEnabled($enabled): string
    {
        return (int) $enabled === 1 ? self::TERBIT : self::DRAF;
    }

    /**
     * Boleh tidaknya transisi status oleh peran tertentu.
     * Peran: 'penulis' (termasuk kontributor) dan 'editor' (redaksi/admin).
     */
    public static function transisiDiizinkan(string $dari, string $ke, string $peran): bool
    {
        if (! self::hasKey($dari) || ! self::hasKey($ke) || $dari === $ke) {
            return false;
        }

        return match (true) {
            $dari === self::DRAF && $ke === self::DIPERIKSA_EDITOR => true,
            $peran === 'editor' && $dari === self::DIPERIKSA_EDITOR && $ke === self::DISETUJUI => true,
            $peran === 'editor' && $dari === self::DIPERIKSA_EDITOR && $ke === self::DRAF => true,
            $peran === 'editor' && $dari === self::DISETUJUI && $ke === self::TERBIT => true,
            $peran === 'editor' && $dari === self::DISETUJUI && $ke === self::DRAF => true,
            $peran === 'editor' && $dari === self::TERBIT && $ke === self::DRAF => true,
            default => false,
        };
    }
}
