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
use App\Events\KejadianBencana\KejadianBencanaSubmitted;
use App\Traits\Upload;
use Illuminate\Support\Facades\View;
use Modules\KejadianBencana\Enums\JenisBencanaEnum;
use Modules\KejadianBencana\Enums\StatusKejadianEnum;
use Modules\KejadianBencana\Enums\StatusPenyaluranEnum;
use Modules\KejadianBencana\Models\KejadianBencanaBantuanModel;
use Modules\KejadianBencana\Models\KejadianBencanaModel;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Pengelolaan kejadian bencana di admin desa (issue #12436).
 */
class KejadianController extends AdminModulController
{
    use Upload;

    public $moduleName      = 'KejadianBencana';
    public $modul_ini       = 'kejadian-bencana';
    public $sub_modul_ini   = 'data-kejadian-bencana';
    public $aliasController = 'kejadian_bencana';

    public function __construct()
    {
        parent::__construct();
        isCan('b');
    }

    public function index()
    {
        return view('kejadianbencana::backend.kejadian.index');
    }

    public function datatables()
    {
        if (! $this->input->is_ajax_request()) {
            return show_404();
        }

        $status = $this->input->get('status') ?: null;
        $jenis  = $this->input->get('jenis_bencana') ?: null;

        return datatables()
            ->of(KejadianBencanaModel::status($status)->jenis($jenis)->latest('waktu_kejadian'))
            ->addColumn('ceklist', static function ($row) {
                if (can('h')) {
                    return '<input type="checkbox" name="id_cb[]" value="' . $row->id . '"/>';
                }
            })
            ->addIndexColumn()
            ->addColumn('aksi', static function ($row): string {
                $aksi = '';

                $aksi .= '<a href="' . ci_route('kejadian_bencana.detail', $row->id) . '" class="btn btn-info btn-sm" title="Detail"><i class="fa fa-eye"></i></a>';

                if (can('u')) {
                    $aksi .= View::make('admin.layouts.components.buttons.edit', [
                        'url' => ci_route('kejadian_bencana.form', $row->id),
                    ])->render();
                }

                if (can('h')) {
                    $aksi .= View::make('admin.layouts.components.buttons.hapus', [
                        'url'           => ci_route('kejadian_bencana.delete', $row->id),
                        'confirmDelete' => true,
                    ])->render();
                }

                return $aksi;
            })
            ->editColumn('jenis_bencana', static fn ($row) => JenisBencanaEnum::valueOf($row->jenis_bencana) ?? $row->jenis_bencana)
            ->editColumn('waktu_kejadian', static fn ($row) => tgl_indo2($row->waktu_kejadian))
            ->editColumn('status', static function ($row): string {
                $class = match ($row->status) {
                    StatusKejadianEnum::BERLANGSUNG => 'label-danger',
                    StatusKejadianEnum::MEREDA      => 'label-warning',
                    default                         => 'label-success',
                };

                return '<span class="label ' . $class . '">' . (StatusKejadianEnum::valueOf($row->status) ?? $row->status) . '</span>';
            })
            ->editColumn('jalan_terputus', static fn ($row) => $row->jalan_terputus
                ? '<span class="label label-danger">Ya</span>'
                : '<span class="label label-success">Tidak</span>')
            ->rawColumns(['ceklist', 'aksi', 'status', 'jalan_terputus'])
            ->make();
    }

    public function form($id = null)
    {
        isCan('u');

        if ($id) {
            $data['action']        = 'Ubah';
            $data['form_action']   = ci_route('kejadian_bencana.update', $id);
            $data['kejadian']      = KejadianBencanaModel::findOrFail($id);
            $data['catatan']       = '';
        } else {
            $data['action']        = 'Tambah';
            $data['form_action']   = ci_route('kejadian_bencana.insert');
            $data['kejadian']      = new KejadianBencanaModel();
            $data['catatan']       = '';
        }

        $data['jenis_bencana'] = JenisBencanaEnum::all();
        $data['status_kejadian'] = StatusKejadianEnum::all();
        $data['status_enum'] = StatusEnum::all();

        return view('kejadianbencana::backend.kejadian.form', $data);
    }

    public function insert(): void
    {
        isCan('u');

        $validated = $this->validateRequest();

        if (! $validated) {
            redirect_with('error', 'Data kejadian bencana tidak valid. Periksa kembali isian form.');
        }

        $validated['config_id'] = identitas('id');
        $validated['foto']      = $this->handleFoto();
        $validated['status']    = $this->request['status'] ?? StatusKejadianEnum::BERLANGSUNG;

        $kejadian = KejadianBencanaModel::create($validated);

        $kejadian->catatRiwayat('Kejadian pertama kali dicatat.', $validated['foto']);

        if ($kejadian->status === StatusKejadianEnum::BERLANGSUNG) {
            event(new KejadianBencanaSubmitted($kejadian));
        }

        redirect_with('success', 'Berhasil Tambah Data Kejadian Bencana');
    }

    public function update($id = null): void
    {
        isCan('u');

        $kejadian = KejadianBencanaModel::findOrFail($id);
        $statusLama = $kejadian->status;

        $validated = $this->validateRequest($kejadian);

        if (! $validated) {
            redirect_with('error', 'Data kejadian bencana tidak valid. Periksa kembali isian form.');
        }

        $validated['foto']   = $this->handleFoto($kejadian->foto) ?? $kejadian->foto;
        $validated['status'] = $this->request['status'] ?? $kejadian->status;

        $kejadian->update($validated);

        // Setiap pembaruan tersimpan sebagai riwayat agar Pemda melihat perkembangannya.
        $catatan = trim((string) ($this->request['catatan_pembaruan'] ?? ''));
        $kejadian->catatRiwayat($catatan !== '' ? $catatan : null, $validated['foto']);

        if ($kejadian->status === StatusKejadianEnum::BERLANGSUNG && $statusLama !== StatusKejadianEnum::BERLANGSUNG) {
            event(new KejadianBencanaSubmitted($kejadian));
        }

        redirect_with('success', 'Berhasil Ubah Data Kejadian Bencana');
    }

    public function detail($id)
    {
        $kejadian = KejadianBencanaModel::with(['riwayat', 'bantuan'])->findOrFail($id);

        $data = [
            'kejadian'          => $kejadian,
            'status_penyaluran' => StatusPenyaluranEnum::all(),
        ];

        return view('kejadianbencana::backend.kejadian.detail', $data);
    }

    public function delete($id = null): void
    {
        isCan('h');

        $ids = $id ?? $this->request['id_cb'] ?? [];

        foreach ((array) $ids as $idHapus) {
            $kejadian = KejadianBencanaModel::find($idHapus);

            if ($kejadian && $kejadian->foto) {
                @unlink(FCPATH . LOKASI_FOTO_KEJADIAN_BENCANA . $kejadian->foto);
            }
        }

        if (KejadianBencanaModel::destroy($ids)) {
            redirect_with('success', 'Berhasil Hapus Data');
        }

        redirect_with('error', 'Gagal Hapus Data');
    }

    public function storeBantuan($id): void
    {
        isCan('u');

        $kejadian = KejadianBencanaModel::findOrFail($id);
        $bantuan  = $this->validateBantuan();

        if (! $bantuan) {
            redirect_with('error', 'Data kebutuhan bantuan tidak valid.', ci_route('kejadian_bencana.detail', $id));
        }

        $bantuan['config_id']          = $kejadian->config_id;
        $bantuan['kejadian_bencana_id'] = $kejadian->id;

        $kejadian->bantuan()->create($bantuan);

        redirect_with('success', 'Berhasil Tambah Kebutuhan Bantuan', ci_route('kejadian_bencana.detail', $id));
    }

    public function updateBantuan($id): void
    {
        isCan('u');

        $bantuan = KejadianBencanaBantuanModel::findOrFail($id);
        $validated = $this->validateBantuan();

        if (! $validated) {
            redirect_with('error', 'Data kebutuhan bantuan tidak valid.', ci_route('kejadian_bencana.detail', $bantuan->kejadian_bencana_id));
        }

        $bantuan->update($validated);

        redirect_with('success', 'Berhasil Ubah Kebutuhan Bantuan', ci_route('kejadian_bencana.detail', $bantuan->kejadian_bencana_id));
    }

    public function deleteBantuan($id): void
    {
        isCan('h');

        $bantuan = KejadianBencanaBantuanModel::findOrFail($id);
        $kejadianId = $bantuan->kejadian_bencana_id;

        if ($bantuan->delete()) {
            redirect_with('success', 'Berhasil Hapus Kebutuhan Bantuan', ci_route('kejadian_bencana.detail', $kejadianId));
        }

        redirect_with('error', 'Gagal Hapus Kebutuhan Bantuan', ci_route('kejadian_bencana.detail', $kejadianId));
    }

    protected function validateRequest(?KejadianBencanaModel $kejadian = null): ?array
    {
        $judul = trim((string) ($this->request['judul'] ?? ''));
        $jenis = (string) ($this->request['jenis_bencana'] ?? '');
        $waktu = trim((string) ($this->request['waktu_kejadian'] ?? ''));

        if ($judul === '' || ! JenisBencanaEnum::hasKey($jenis) || $waktu === '') {
            return null;
        }

        $status = (string) ($this->request['status'] ?? StatusKejadianEnum::BERLANGSUNG);

        if (! StatusKejadianEnum::hasKey($status)) {
            return null;
        }

        $angka = static fn ($key) => max(0, (int) ($this->request[$key] ?? 0));

        return [
            'judul'              => $judul,
            'jenis_bencana'      => $jenis,
            'waktu_kejadian'     => $waktu,
            'waktu_selesai'      => trim((string) ($this->request['waktu_selesai'] ?? '')) ?: null,
            'dusun'              => trim((string) ($this->request['dusun'] ?? '')) ?: null,
            'rw'                 => trim((string) ($this->request['rw'] ?? '')) ?: null,
            'rt'                 => trim((string) ($this->request['rt'] ?? '')) ?: null,
            'alamat'             => trim((string) ($this->request['alamat'] ?? '')) ?: null,
            'latitude'           => is_numeric($this->request['latitude'] ?? null) ? $this->request['latitude'] : null,
            'longitude'          => is_numeric($this->request['longitude'] ?? null) ? $this->request['longitude'] : null,
            'keterangan'         => trim((string) ($this->request['keterangan'] ?? '')) ?: null,
            'jumlah_terdampak'   => $angka('jumlah_terdampak'),
            'korban_meninggal'   => $angka('korban_meninggal'),
            'korban_luka'        => $angka('korban_luka'),
            'korban_mengungsi'   => $angka('korban_mengungsi'),
            'rumah_rusak'        => $angka('rumah_rusak'),
            'fasilitas_rusak'    => $angka('fasilitas_rusak'),
            'jalan_terputus'     => (bool) ($this->request['jalan_terputus'] ?? false),
            'sumber_data'        => trim((string) ($this->request['sumber_data'] ?? '')) ?: null,
        ];
    }

    protected function validateBantuan(): ?array
    {
        $jenis = trim((string) ($this->request['jenis_bantuan'] ?? ''));
        $status = (string) ($this->request['status_penyaluran'] ?? StatusPenyaluranEnum::DIBUTUHKAN);

        if ($jenis === '' || ! StatusPenyaluranEnum::hasKey($status)) {
            return null;
        }

        return [
            'jenis_bantuan'     => $jenis,
            'jumlah'            => is_numeric($this->request['jumlah'] ?? null) ? max(0, (float) $this->request['jumlah']) : 0,
            'satuan'            => trim((string) ($this->request['satuan'] ?? '')) ?: null,
            'status_penyaluran' => $status,
            'keterangan'        => trim((string) ($this->request['keterangan_bantuan'] ?? '')) ?: null,
        ];
    }

    protected function handleFoto(?string $fotoLama = null): ?string
    {
        $dir = FCPATH . LOKASI_FOTO_KEJADIAN_BENCANA;

        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        return $this->uploadGambar('foto', LOKASI_FOTO_KEJADIAN_BENCANA, old_filename: $fotoLama, filename: null) ?? $fotoLama;
    }
}
