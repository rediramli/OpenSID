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
 * Hak Cipta 2016 - 2026 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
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
 * KEWAJIBAN APAPUN ATAS PENGGUNAAN ATAU LAINNYA TERKAIT APLIKASI INI.
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2026 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use App\Enums\StatusHunianRumahEnum;
use App\Models\DataRumah;
use App\Models\Wilayah;
use App\Traits\Upload;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

defined('BASEPATH') || exit('No direct script access allowed');

class Data_rumah extends Admin_Controller
{
    use Upload;

    public $modul_ini     = 'kependudukan';
    public $sub_modul_ini = 'data-rumah';
    public $akses_modul   = 'data-rumah';

    public function __construct()
    {
        file_put_contents('/tmp/opencode/datarumah-debug.log', "ctor start\n", FILE_APPEND);
        parent::__construct();
        file_put_contents('/tmp/opencode/datarumah-debug.log', 'after parent, can-b=' . var_export(can('b'), true) . "\n", FILE_APPEND);
        isCan('b');
        file_put_contents('/tmp/opencode/datarumah-debug.log', "ctor passed\n", FILE_APPEND);
    }

    public function index()
    {
        $statistik = DataRumah::query()
            ->select('status_hunian', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_hunian')
            ->pluck('jumlah', 'status_hunian');

        foreach (StatusHunianRumahEnum::keys() as $status) {
            $statistik->put($status, (int) ($statistik->get($status) ?? 0));
        }

        return view('admin.data_rumah.index', [
            'statistik'       => $statistik,
            'status_hunian'   => StatusHunianRumahEnum::all(),
        ]);
    }

    public function datatables()
    {
        if ($this->input->is_ajax_request()) {
            $status = $this->input->get('status_hunian');

            return datatables(
                DataRumah::with([
                    'pemilik:id,nama',
                    'wilayah:id,dusun,rw,rt',
                ])->statusHunian($status)
            )
                ->addIndexColumn()
                ->addColumn('aksi', static function ($row): string {
                    $aksi = View::make('admin.layouts.components.buttons.edit', [
                        'url' => "data_rumah/form/{$row->id}",
                    ])->render();

                    $aksi .= View::make('admin.layouts.components.buttons.hapus', [
                        'url'           => "data_rumah/delete/{$row->id}",
                        'confirmDelete' => true,
                    ])->render();

                    return $aksi;
                })
                ->addColumn('wilayah_tampil', static function ($row): string {
                    $wilayah = $row->wilayah;

                    return e($wilayah
                        ? trim(strtoupper((string) setting('sebutan_dusun')) . ' ' . ($wilayah->dusun ?? '') . ' RW ' . ($wilayah->rw ?? '') . ' RT ' . ($wilayah->rt ?? ''))
                        : '-');
                })
                ->addColumn('pemilik_tampil', static fn ($row): string => e($row->pemilik?->nama ?: ($row->nama_penanggung_jawab ?: '-')))
                ->addColumn('foto_tampil', static function ($row): string {
                    return $row->foto
                        ? '<img src="' . base_url(LOKASI_FOTO_RUMAH . 'kecil_' . $row->foto) . '" class="img-responsive" width="60">'
                        : '-';
                })
                ->editColumn('status_hunian', static fn ($row): string => '<span class="label label-primary">' . e($row->status_label) . '</span>')
                ->rawColumns(['aksi', 'status_hunian', 'foto_tampil'])
                ->make();
        }

        return show_404();
    }

    public function form($id = '')
    {
        isCan('u');

        $utama = $id ? DataRumah::findOrFail($id) : new DataRumah();

        return view('admin.data_rumah.form', [
            'action'        => $id ? 'Ubah' : 'Tambah',
            'form_action'   => $id ? ci_route('data_rumah.update', $id) : ci_route('data_rumah.create'),
            'utama'         => $utama,
            'status_hunian' => StatusHunianRumahEnum::all(),
            'list_wilayah'   => Wilayah::orderBy('dusun')->orderBy('rw')->orderBy('rt')->get(['id', 'dusun', 'rw', 'rt']),
            'list_pemilik'   => DB::table('penduduk_hidup')
                ->select('id', 'nik', 'nama')
                ->where('nik', '<>', '')
                ->where('config_id', identitas('id'))
                ->orderBy('nama')
                ->get(),
            'list_rtm'      => DB::table('tweb_rtm')
                ->select('id', 'no_kk')
                ->where('config_id', identitas('id'))
                ->orderBy('no_kk')
                ->get(),
            'desa'          => identitas(),
        ]);
    }

    public function create(): void
    {
        isCan('u');

        try {
            DataRumah::create($this->validasi($this->request));
            redirect_with('success', 'Berhasil Tambah Data');
        } catch (Exception $e) {
            log_message('error', $e->getMessage());
            redirect_with('error', 'Gagal Tambah Data');
        }
    }

    public function update($id): void
    {
        isCan('u');

        try {
            $utama = DataRumah::findOrFail($id);
            $utama->update($this->validasi($this->request, $utama->foto));
            redirect_with('success', 'Berhasil Ubah Data');
        } catch (Exception $e) {
            log_message('error', $e->getMessage());
            redirect_with('error', 'Gagal Ubah Data');
        }
    }

    public function delete($id): void
    {
        isCan('d');

        $utama = DataRumah::findOrFail($id);

        if ($utama->foto) {
            @unlink(FCPATH . LOKASI_FOTO_RUMAH . $utama->foto);
            @unlink(FCPATH . LOKASI_FOTO_RUMAH . 'kecil_' . $utama->foto);
            @unlink(FCPATH . LOKASI_FOTO_RUMAH . 'sedang_' . $utama->foto);
        }

        $utama->delete();

        redirect_with('success', 'Berhasil Hapus Data');
    }

    private function validasi(array $request, ?string $fotoLama = null): array
    {
        $data = DataRumah::validasiIsian($request);

        if (! empty($_FILES['foto']['name'])) {
            $lokasiFoto = FCPATH . LOKASI_FOTO_RUMAH;
            if (! is_dir($lokasiFoto)) {
                mkdir($lokasiFoto, 0755, true);
            }
            $data['foto'] = $this->uploadPicture('foto', LOKASI_FOTO_RUMAH);
        } elseif ($fotoLama !== null) {
            $data['foto'] = $fotoLama;
        }

        return $data;
    }
}
