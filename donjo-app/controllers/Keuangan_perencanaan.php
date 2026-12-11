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

use App\Enums\BidangBelanjaEnum;
use App\Enums\SumberDanaPerencanaanEnum;
use App\Enums\StatusUsulanEnum;
use App\Models\KeuanganPerencanaanPagu;
use App\Models\KeuanganPerencanaanUsulan;
use App\Services\KeuanganPerencanaanService;
use Illuminate\Support\Facades\View;

defined('BASEPATH') || exit('No direct script access allowed');

class Keuangan_perencanaan extends Admin_Controller
{
    public $modul_ini     = 'keuangan';
    public $sub_modul_ini = 'keuangan-perencanaan';

    public function __construct()
    {
        parent::__construct();
        isCan('b');
    }

    public function index()
    {
        $data = [
            'tab'          => 'pagu',
            'tahun'        => $this->tahunAktif(),
            'daftar_tahun' => $this->daftarTahun(),
            'sumber_dana'  => SumberDanaPerencanaanEnum::all(),
        ];

        return view('admin.keuangan.perencanaan.index', $data);
    }

    public function usulan()
    {
        $data = [
            'tab'          => 'usulan',
            'tahun'        => $this->tahunAktif(),
            'daftar_tahun' => $this->daftarTahun(),
            'bidang'       => BidangBelanjaEnum::all(),
            'status'       => StatusUsulanEnum::all(),
        ];

        return view('admin.keuangan.perencanaan.usulan', $data);
    }

    public function rkpdes()
    {
        $tahun  = $this->tahunAktif();
        $pagu   = KeuanganPerencanaanPagu::where('tahun', $tahun)->get();
        $usulan = KeuanganPerencanaanUsulan::where('tahun', $tahun)
            ->where('status', StatusUsulanEnum::DITERIMA)
            ->orderBy('bidang')
            ->orderBy('prioritas')
            ->get();

        $data = [
            'tab'          => 'rkpdes',
            'tahun'        => $tahun,
            'daftar_tahun' => $this->daftarTahun(),
            'usulan'       => $usulan,
            'pagu'         => $pagu,
            'rekap'        => KeuanganPerencanaanService::rekap($usulan->toArray(), $pagu->pluck('pagu', 'sumber_dana')->toArray()),
            'bidang'       => BidangBelanjaEnum::all(),
            'sumber_dana'  => SumberDanaPerencanaanEnum::all(),
        ];

        return view('admin.keuangan.perencanaan.rkpdes', $data);
    }

    public function paguDatatables()
    {
        if (! $this->input->is_ajax_request()) {
            return show_404();
        }

        $tahun = (int) $this->input->get('tahun');

        return datatables()->of(KeuanganPerencanaanPagu::when($tahun, static fn ($query) => $query->where('tahun', $tahun)))
            ->addIndexColumn()
            ->addColumn('nama_sumber', static fn ($row): string => e(SumberDanaPerencanaanEnum::valueOf($row->sumber_dana) ?? $row->sumber_dana))
            ->editColumn('pagu', static fn ($row): string => 'Rp ' . number_format((int) $row->pagu, 0, ',', '.'))
            ->addColumn('aksi', static function ($row): string {
                $aksi = View::make('admin.layouts.components.buttons.edit', [
                    'url' => 'keuangan/perencanaan/pagu_form/' . $row->id,
                ])->render();

                $aksi .= View::make('admin.layouts.components.buttons.hapus', [
                    'url'           => ci_route('keuangan.perencanaan.pagu.hapus', $row->id),
                    'confirmDelete' => true,
                ])->render();

                return $aksi;
            })
            ->rawColumns(['aksi'])
            ->make();
    }

    public function paguForm($id = '')
    {
        isCan('u');

        $data = [
            'main'        => $id ? KeuanganPerencanaanPagu::findOrFail($id) : null,
            'form_action' => ci_route('keuangan.perencanaan.pagu.simpan'),
            'sumber_dana' => SumberDanaPerencanaanEnum::all(),
            'tahun'       => $this->tahunAktif(),
        ];

        return view('admin.keuangan.perencanaan.pagu_form', $data);
    }

    public function paguSimpan()
    {
        isCan('u');

        $id      = (int) $this->input->post('id');
        $tahun   = (int) $this->input->post('tahun');
        $sumber  = (string) $this->input->post('sumber_dana');
        $pagu    = (int) bilangan($this->input->post('pagu'));
        $keterangan = $this->security->xss_clean(trim((string) $this->input->post('keterangan')));

        if ($tahun < 2000 || ! SumberDanaPerencanaanEnum::hasKey($sumber) || $pagu < 0) {
            redirect_with('error', 'Data pagu indikatif tidak valid', 'keuangan/perencanaan');
        }

        $data = [
            'tahun'       => $tahun,
            'sumber_dana' => $sumber,
            'pagu'        => $pagu,
            'keterangan'  => $keterangan ?: null,
        ];

        if ($id) {
            $paguRow = KeuanganPerencanaanPagu::findOrFail($id);
            $paguRow->update($data);
        } else {
            KeuanganPerencanaanPagu::updateOrCreate(
                ['tahun' => $tahun, 'sumber_dana' => $sumber],
                $data
            );
        }

        redirect_with('success', 'Berhasil Simpan Pagu Indikatif', 'keuangan/perencanaan');
    }

    public function paguHapus($id)
    {
        isCan('h');

        if (! KeuanganPerencanaanPagu::destroy($id)) {
            redirect_with('error', 'Gagal Hapus Pagu Indikatif', 'keuangan/perencanaan');
        }

        redirect_with('success', 'Berhasil Hapus Pagu Indikatif', 'keuangan/perencanaan');
    }

    public function usulanDatatables()
    {
        if (! $this->input->is_ajax_request()) {
            return show_404();
        }

        $tahun  = (int) $this->input->get('tahun');
        $bidang = $this->input->get('bidang');
        $status = $this->input->get('status');

        return datatables()->of(
            KeuanganPerencanaanUsulan::when($tahun, static fn ($query) => $query->where('tahun', $tahun))
                ->when($bidang !== '' && $bidang !== null, static fn ($query) => $query->where('bidang', (int) $bidang))
                ->when($status !== '' && $status !== null, static fn ($query) => $query->where('status', (int) $status))
        )
            ->addIndexColumn()
            ->addColumn('nama_bidang', static fn ($row): string => e(BidangBelanjaEnum::valueOf($row->bidang) ?? '-'))
            ->addColumn('nama_sumber', static fn ($row): string => e(SumberDanaPerencanaanEnum::valueOf($row->sumber_dana) ?? $row->sumber_dana))
            ->addColumn('nama_status', static fn ($row): string => e(StatusUsulanEnum::valueOf($row->status) ?? '-'))
            ->editColumn('perkiraan_biaya', static fn ($row): string => 'Rp ' . number_format((int) $row->perkiraan_biaya, 0, ',', '.'))
            ->addColumn('aksi', static function ($row): string {
                $aksi = View::make('admin.layouts.components.buttons.edit', [
                    'url' => 'keuangan/perencanaan/usulan_form/' . $row->id,
                ])->render();

                $aksi .= View::make('admin.layouts.components.buttons.hapus', [
                    'url'           => ci_route('keuangan.perencanaan.usulan.hapus', $row->id),
                    'confirmDelete' => true,
                ])->render();

                return $aksi;
            })
            ->rawColumns(['aksi'])
            ->make();
    }

    public function usulanForm($id = '')
    {
        isCan('u');

        $data = [
            'main'         => $id ? KeuanganPerencanaanUsulan::findOrFail($id) : null,
            'form_action'  => ci_route('keuangan.perencanaan.usulan.simpan'),
            'bidang'       => BidangBelanjaEnum::all(),
            'sumber_dana'  => SumberDanaPerencanaanEnum::all(),
            'status'       => StatusUsulanEnum::all(),
            'tahun'        => $this->tahunAktif(),
        ];

        return view('admin.keuangan.perencanaan.usulan_form', $data);
    }

    public function usulanSimpan()
    {
        isCan('u');

        $id      = (int) $this->input->post('id');
        $tahun   = (int) $this->input->post('tahun');
        $bidang  = (int) $this->input->post('bidang');
        $sumber  = (string) $this->input->post('sumber_dana');
        $status  = (int) $this->input->post('status');
        $biaya   = (int) bilangan($this->input->post('perkiraan_biaya'));

        if ($tahun < 2000 || ! BidangBelanjaEnum::hasKey($bidang) || ! SumberDanaPerencanaanEnum::hasKey($sumber) || ! StatusUsulanEnum::hasKey($status) || $biaya < 0) {
            redirect_with('error', 'Data usulan tidak valid', 'keuangan/perencanaan/usulan');
        }

        $namaKegiatan = $this->security->xss_clean(trim((string) $this->input->post('nama_kegiatan')));

        if ($namaKegiatan === '') {
            redirect_with('error', 'Nama kegiatan wajib diisi', 'keuangan/perencanaan/usulan');
        }

        $data = [
            'tahun'           => $tahun,
            'asal_usulan'     => $this->security->xss_clean(trim((string) $this->input->post('asal_usulan'))) ?: null,
            'bidang'          => $bidang,
            'nama_kegiatan'   => $namaKegiatan,
            'lokasi'          => $this->security->xss_clean(trim((string) $this->input->post('lokasi'))) ?: null,
            'volume'          => $this->input->post('volume') !== '' ? (float) str_replace(',', '.', $this->input->post('volume')) : null,
            'satuan'          => trim((string) $this->input->post('satuan')) ?: null,
            'perkiraan_biaya' => $biaya,
            'sumber_dana'     => $sumber,
            'prioritas'       => (int) $this->input->post('prioritas'),
            'status'          => $status,
            'keterangan'      => $this->security->xss_clean(trim((string) $this->input->post('keterangan'))) ?: null,
        ];

        if ($id) {
            KeuanganPerencanaanUsulan::findOrFail($id)->update($data);
        } else {
            KeuanganPerencanaanUsulan::create($data);
        }

        redirect_with('success', 'Berhasil Simpan Usulan Kegiatan', 'keuangan/perencanaan/usulan');
    }

    public function usulanHapus($id)
    {
        isCan('h');

        if (! KeuanganPerencanaanUsulan::destroy($id)) {
            redirect_with('error', 'Gagal Hapus Usulan', 'keuangan/perencanaan/usulan');
        }

        redirect_with('success', 'Berhasil Hapus Usulan', 'keuangan/perencanaan/usulan');
    }

    public function rkpdesEkspor()
    {
        $tahun  = (int) ($this->input->get('tahun') ?: $this->tahunAktif());
        $usulan = KeuanganPerencanaanUsulan::where('tahun', $tahun)
            ->where('status', StatusUsulanEnum::DITERIMA)
            ->orderBy('bidang')
            ->orderBy('prioritas')
            ->get();

        $filename = 'rkpdes-' . $tahun . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Tahun', 'Bidang', 'Nama Kegiatan', 'Asal Usulan', 'Lokasi', 'Volume', 'Satuan', 'Perkiraan Biaya', 'Sumber Dana', 'Prioritas', 'Status']);

        foreach ($usulan as $item) {
            fputcsv($out, [
                $item->tahun,
                BidangBelanjaEnum::valueOf($item->bidang) ?? '-',
                $item->nama_kegiatan,
                $item->asal_usulan,
                $item->lokasi,
                $item->volume,
                $item->satuan,
                $item->perkiraan_biaya,
                SumberDanaPerencanaanEnum::valueOf($item->sumber_dana) ?? $item->sumber_dana,
                $item->prioritas,
                StatusUsulanEnum::valueOf($item->status) ?? '-',
            ]);
        }

        fclose($out);
        exit;
    }

    private function tahunAktif(): int
    {
        return (int) ($this->input->get('tahun') ?: setting('apbdes_tahun') ?: date('Y'));
    }

    private function daftarTahun(): array
    {
        $tahun = collect(range((int) date('Y') - 1, (int) date('Y') + 2))
            ->merge(KeuanganPerencanaanPagu::pluck('tahun'))
            ->merge(KeuanganPerencanaanUsulan::pluck('tahun'))
            ->map(static fn ($item): int => (int) $item)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        return $tahun;
    }
}
