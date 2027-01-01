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

class RingkasanCerdas extends Web_Controller
{
    protected RingkasanCerdasService $service;

    public function __construct()
    {
        parent::__construct();
        $this->service = new RingkasanCerdasService();
    }

    public function api(): void
    {
        $payload = $this->service->payloadPublik();

        if (! $payload['aktif']) {
            $this->kirimJson([
                'status'  => 'forbidden',
                'message' => 'Publikasi Ringkasan Cerdas Desa sedang dinonaktifkan.',
            ], 403);

            return;
        }

        $topik = $this->input->get('topik', true);
        $cari  = $this->input->get('cari', true);
        if ($topik || $cari) {
            $payload['datasets'] = $this->service->daftarDataset($topik, $cari, true);
        }

        $this->kirimJson([
            'status' => 'ok',
            'data'   => $payload,
        ]);
    }

    public function dataset(string $slug): void
    {
        if (! $this->service->datasetBolehPublik($slug)) {
            $this->kirimJson([
                'status'  => 'forbidden',
                'message' => 'Dataset ini tidak dipublikasikan untuk umum.',
            ], 403);

            return;
        }

        $data = $this->service->ambilDataDataset($slug);
        if ($data === null) {
            $this->kirimJson([
                'status'  => 'error',
                'message' => 'Dataset tidak ditemukan.',
            ], 404);

            return;
        }

        $this->kirimJson([
            'status' => 'ok',
            'data'   => $data,
        ]);
    }

    public function unduh(string $slug): void
    {
        if (! $this->service->datasetBolehPublik($slug)) {
            $this->kirimJson([
                'status'  => 'forbidden',
                'message' => 'Dataset ini tidak diizinkan untuk diunduh secara publik.',
            ], 403);

            return;
        }

        $format = strtolower((string) ($this->input->get('format', true) ?: 'csv'));

        if ($format === 'xlsx') {
            $file = $this->service->eksporXlsx($slug);
            if ($file === null) {
                $this->kirimJson(['status' => 'error', 'message' => 'Dataset tidak ditemukan.'], 404);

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
            $this->kirimJson(['status' => 'error', 'message' => 'Dataset tidak ditemukan.'], 404);

            return;
        }

        $this->output
            ->set_content_type($csv['mime'])
            ->set_header('Content-Disposition: attachment; filename="' . $csv['filename'] . '"')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output($csv['content']);
    }

    protected function kirimJson(array $payload, int $status = 200): void
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
}
