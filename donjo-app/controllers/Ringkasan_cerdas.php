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

use App\Services\RingkasanCerdasService;

defined('BASEPATH') || exit('No direct script access allowed');

class Ringkasan_cerdas extends Admin_Controller
{
    public $modul_ini     = 'statistik';
    public $sub_modul_ini = 'ringkasan-cerdas';
    public $akses_modul   = 'ringkasan-cerdas';

    protected RingkasanCerdasService $service;

    public function __construct()
    {
        parent::__construct();
        isCan('b');
        $this->service = new RingkasanCerdasService();
    }

    public function index(): void
    {
        $topik = $this->input->get('topik', true) ?: 'semua';
        $cari  = $this->input->get('cari', true) ?: '';

        $angkaKunci = $this->service->ringkasanAngkaKunci();
        $ringkasan  = $this->service->ringkasanOtomatis($angkaKunci);

        $data = [
            'angka_kunci'      => $angkaKunci,
            'ringkasan'        => $ringkasan,
            'topik_list'       => $this->service->daftarTopik(),
            'topik_aktif'      => $topik,
            'cari'             => $cari,
            'datasets'         => $this->service->daftarDataset($topik, $cari),
            'semua_dataset'    => $this->service->katalogDataset(),
            'semua_indikator'  => RingkasanCerdasService::SEMUA_INDIKATOR,
            'pengaturan'       => $this->service->pengaturanPublikasi(),
            'api_publik_url'   => ci_route('ringkasan-cerdas.api'),
            'can_update'       => can('u'),
        ];

        view('admin.ringkasan_cerdas.index', $data);
    }

    public function perbarui(): void
    {
        $angkaKunci = $this->service->ringkasanAngkaKunci(true);
        $ringkasan  = $this->service->ringkasanOtomatis($angkaKunci);

        $this->kirimJson([
            'status'      => 'ok',
            'angka_kunci' => $angkaKunci,
            'ringkasan'   => $ringkasan,
        ]);
    }

    public function dataset(string $slug): void
    {
        $refresh = (bool) $this->input->get('refresh');
        $data    = $this->service->ambilDataDataset($slug, $refresh);

        if ($data === null) {
            $this->kirimJson(['status' => 'error', 'message' => 'Dataset tidak ditemukan.'], 404);

            return;
        }

        $this->kirimJson([
            'status' => 'ok',
            'data'   => $data,
        ]);
    }

    public function unduh(string $slug): void
    {
        $format = strtolower((string) ($this->input->get('format', true) ?: 'csv'));

        if ($format === 'xlsx') {
            $file = $this->service->eksporXlsx($slug);
            if ($file === null) {
                show_404();

                return;
            }

            $content = file_get_contents($file['path']);
            @unlink($file['path']);

            $this->output
                ->set_content_type($file['mime'])
                ->set_header('Content-Disposition: attachment; filename="' . $file['filename'] . '"')
                ->set_header('X-Content-Type-Options: nosniff')
                ->set_output($content === false ? '' : $content);

            return;
        }

        $csv = $this->service->eksporCsv($slug);
        if ($csv === null) {
            show_404();

            return;
        }

        $this->output
            ->set_content_type($csv['mime'])
            ->set_header('Content-Disposition: attachment; filename="' . $csv['filename'] . '"')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output($csv['content']);
    }

    public function simpan_pengaturan(): void
    {
        isCan('u');

        $payload = [
            'aktif'     => $this->input->post('publik_aktif'),
            'narasi'    => $this->input->post('publik_narasi'),
            'indikator' => $this->input->post('indikator') ?: [],
            'dataset'   => $this->input->post('dataset') ?: [],
        ];

        $tersimpan = $this->service->simpanPengaturanPublikasi($payload);

        if ($this->input->is_ajax_request()) {
            $this->kirimJson([
                'status'     => 'ok',
                'message'    => 'Pengaturan publikasi Ringkasan Cerdas berhasil disimpan.',
                'pengaturan' => $tersimpan,
            ]);

            return;
        }

        redirect_with('success', 'Pengaturan publikasi Ringkasan Cerdas berhasil disimpan.', 'ringkasan_cerdas');
    }

    protected function kirimJson(array $payload, int $status = 200): void
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
}
