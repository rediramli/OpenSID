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
 * TERSIRAT. PENULIS ATAU PEMEGANG HAK CIPTA SAMA SEKALI TIDAK BERTANGGUNG JAWAB ATAS KLAIM, KERUSAKAN ATAU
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

use App\Enums\PeristiwaPendudukEnum;
use App\Enums\StatusDasarEnum;
use App\Models\LogPenduduk;
use App\Models\Pamong;
use App\Models\Pemakaman as PemakamanModel;
use App\Models\Penduduk;

defined('BASEPATH') || exit('No direct script access allowed');

class Pemakaman extends Admin_Controller
{
    public $modul_ini     = 'kependudukan';
    public $sub_modul_ini = 'buku-pokok-pemakaman';

    public function __construct()
    {
        parent::__construct();
        isCan('b');
    }

    public function index(): void
    {
        $data['controller']   = $this->controller;
        $data['main_content'] = 'admin.dokumen.pemakaman.table';
        $data['subtitle']     = 'Buku Pokok Pemakaman';
        $data['selected_nav'] = 'pemakaman';

        view('admin.bumindes.umum.main', $data);
    }

    public function datatables()
    {
        if ($this->input->is_ajax_request()) {
            $data = PemakamanModel::query()
                ->leftJoin('tweb_penduduk', 'pemakaman.id_pend', '=', 'tweb_penduduk.id')
                ->select([
                    'pemakaman.*',
                    'tweb_penduduk.nik',
                    'tweb_penduduk.nama',
                ]);

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('aksi', static function ($row): string {
                    $aksi = '';

                    if (can('u')) {
                        $aksi .= '<a href="' . site_url("pemakaman/form/{$row->id}") . '" class="btn bg-orange btn-sm" title="Ubah Data"><i class="fa fa-edit"></i></a> ';
                    }

                    if (can('h')) {
                        $aksi .= '<a href="' . site_url("pemakaman/delete/{$row->id}") . '" class="btn bg-maroon btn-sm" title="Hapus Data" onclick="return confirm(\'Yakin menghapus data pemakaman ini?\')"><i class="fa fa-trash-o"></i></a>';
                    }

                    return $aksi;
                })
                ->editColumn('tgl_pemakaman', static fn ($row): string => $row->tgl_pemakaman ? tgl_indo($row->tgl_pemakaman) : '-')
                ->rawColumns(['aksi'])
                ->make();
        }

        return show_404();
    }

    public function form($id = null): void
    {
        isCan('u');

        $data['form_action'] = site_url("pemakaman/simpan/{$id}");
        $data['pemakaman']   = $id ? PemakamanModel::findOrFail($id) : new PemakamanModel();

        // Daftar penduduk berstatus meninggal untuk dipilih
        $data['list_almarhum'] = Penduduk::query()
            ->where('status_dasar', StatusDasarEnum::MATI)
            ->orderBy('nama')
            ->get(['id', 'nik', 'nama']);

        view('admin.dokumen.pemakaman.form', $data);
    }

    public function simpan($id = null): void
    {
        isCan('u');

        $post = $this->input->post();
        $data = [
            'id_pend'          => $post['id_pend'] ?: null,
            'tgl_pemakaman'    => $post['tgl_pemakaman'] ? tgl_indo_in($post['tgl_pemakaman']) : null,
            'tempat_pemakaman' => htmlentities((string) $post['tempat_pemakaman']),
            'alamat_pemakaman' => htmlentities((string) $post['alamat_pemakaman']),
            'nama_pelapor'     => htmlentities((string) $post['nama_pelapor']),
            'nik_pelapor'      => preg_replace('/[^0-9]/', '', (string) $post['nik_pelapor']),
            'kontak_keluarga'  => htmlentities((string) $post['kontak_keluarga']),
            'keterangan'       => htmlentities((string) $post['keterangan']),
        ];

        if ($id) {
            PemakamanModel::findOrFail($id)->update($data);
            redirect_with('success', 'Data pemakaman berhasil diperbarui', 'pemakaman');
        }

        PemakamanModel::create($data);
        redirect_with('success', 'Data pemakaman berhasil ditambah', 'pemakaman');
    }

    public function delete($id): void
    {
        isCan('h');

        PemakamanModel::findOrFail($id)->delete();
        redirect_with('success', 'Data pemakaman berhasil dihapus', 'pemakaman');
    }

    // Dialog pilih penandatangan sebelum cetak/unduh. $jenis: buku|pelaporan
    public function dialog_cetak($jenis = 'buku', $aksi = 'cetak')
    {
        $data['aksi']           = $aksi;
        $data['jenis']          = $jenis;
        $data['form_action']    = site_url("pemakaman/daftar/{$jenis}/{$aksi}");
        $data['pamong']         = Pamong::penandaTangan()->get()->toArray();
        $data['pamong_ttd']     = Pamong::sekretarisDesa()->first();
        $data['pamong_ketahui'] = Pamong::kepalaDesa()->first();

        return view('admin.dokumen.pemakaman.dialog_cetak', $data);
    }

    // Cetak/unduh daftar sesuai format resmi. $jenis: buku (Lampiran I) | pelaporan (Lampiran II)
    public function daftar($jenis = 'buku', $aksi = '')
    {
        $data = $this->data_cetak($jenis);

        $data['aksi']      = $aksi;
        $data['isi']       = $data['template'];
        $data['letak_ttd'] = ['1', '1', '3'];

        return view('admin.layouts.components.format_cetak', $data);
    }

    private function data_cetak($jenis)
    {
        $main = PemakamanModel::query()
            ->leftJoin('tweb_penduduk', 'pemakaman.id_pend', '=', 'tweb_penduduk.id')
            ->leftJoin('log_penduduk', static function ($join): void {
                $join->on('log_penduduk.id_pend', '=', 'pemakaman.id_pend')
                    ->where('log_penduduk.kode_peristiwa', '=', PeristiwaPendudukEnum::MATI);
            })
            ->select([
                'pemakaman.*',
                'tweb_penduduk.nik',
                'tweb_penduduk.nama',
                'tweb_penduduk.tempatlahir',
                'tweb_penduduk.tanggallahir',
                'log_penduduk.meninggal_di',
                'log_penduduk.tgl_peristiwa as tgl_meninggal',
            ])
            ->orderBy('pemakaman.tgl_pemakaman')
            ->get();

        $data['main']     = $main;
        $data['jenis']    = $jenis;
        $data['desa']     = $this->header['desa'];
        $data['file']     = $jenis === 'pelaporan' ? 'Pelaporan Kematian Desa' : 'Buku Pokok Pemakaman';
        $data['template'] = $jenis === 'pelaporan'
            ? 'admin.dokumen.pemakaman.cetak_pelaporan'
            : 'admin.dokumen.pemakaman.cetak_buku';

        // Penandatangan (untuk Lampiran II)
        $ttdDefault        = Pamong::sekretarisDesa()->first();
        $ketahuiDefault    = Pamong::kepalaDesa()->first();
        $idTtd             = $this->input->get_post('pamong_ttd') ?: $ttdDefault?->pamong_id;
        $idKetahui         = $this->input->get_post('pamong_ketahui') ?: $ketahuiDefault?->pamong_id;
        $data['pamong_ttd']     = $idTtd ? Pamong::selectData()->where('pamong_id', $idTtd)->first()?->toArray() : null;
        $data['pamong_ketahui'] = $idKetahui ? Pamong::selectData()->where('pamong_id', $idKetahui)->first()?->toArray() : null;

        return $data;
    }
}
