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

use App\Enums\StatusEnum;
use App\Models\Modul;
use App\Services\RingkasanCerdasService;
use App\Traits\Migrator;

defined('BASEPATH') || exit('No direct script access allowed');

class Migrasi_rev
{
    use Migrator;

    public function up()
    {
        $this->tambahModulRingkasanCerdas();
        $this->tambahPengaturanRingkasanCerdas();
    }

    protected function tambahModulRingkasanCerdas(): void
    {
        $this->createModul([
            'modul'       => 'Ringkasan Cerdas',
            'slug'        => 'ringkasan-cerdas',
            'url'         => 'ringkasan_cerdas',
            'aktif'       => StatusEnum::YA,
            'ikon'        => 'fa-line-chart',
            'ikon_kecil'  => 'fa-line-chart',
            'level'       => 2,
            'hidden'      => 0,
            'parent'      => Modul::PARENT,
            'parent_slug' => 'statistik',
        ]);
    }

    protected function tambahPengaturanRingkasanCerdas(): void
    {
        $this->createSetting([
            'judul'      => 'Publikasi Ringkasan Cerdas',
            'key'        => RingkasanCerdasService::SETTING_PUBLIK_AKTIF,
            'value'      => '0',
            'keterangan' => 'Aktifkan penayangan Ringkasan Cerdas Desa pada halaman publik dan API tema.',
            'jenis'      => 'boolean',
            'option'     => null,
            'attribute'  => null,
            'kategori'   => 'Ringkasan Cerdas',
        ]);

        $this->createSetting([
            'judul'      => 'Publikasi Narasi Ringkasan Cerdas',
            'key'        => RingkasanCerdasService::SETTING_PUBLIK_NARASI,
            'value'      => '1',
            'keterangan' => 'Tampilkan kalimat ringkasan otomatis pada tampilan publik.',
            'jenis'      => 'boolean',
            'option'     => null,
            'attribute'  => null,
            'kategori'   => 'Ringkasan Cerdas',
        ]);

        $this->createSetting([
            'judul'      => 'Indikator Publik Ringkasan Cerdas',
            'key'        => RingkasanCerdasService::SETTING_PUBLIK_INDIKATOR,
            'value'      => json_encode(RingkasanCerdasService::DEFAULT_INDIKATOR_PUBLIK),
            'keterangan' => 'Daftar indikator angka kunci (JSON array) yang boleh ditampilkan ke publik.',
            'jenis'      => 'textarea',
            'option'     => null,
            'attribute'  => null,
            'kategori'   => 'Ringkasan Cerdas',
        ]);

        $this->createSetting([
            'judul'      => 'Dataset Publik Ringkasan Cerdas',
            'key'        => RingkasanCerdasService::SETTING_PUBLIK_DATASET,
            'value'      => json_encode(RingkasanCerdasService::DEFAULT_DATASET_PUBLIK),
            'keterangan' => 'Daftar slug dataset Ruang Data (JSON array) yang boleh diakses dan diunduh publik.',
            'jenis'      => 'textarea',
            'option'     => null,
            'attribute'  => null,
            'kategori'   => 'Ringkasan Cerdas',
        ]);
    }
}
