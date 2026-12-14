@include('admin.layouts.components.asset_datatables')

@extends('admin.layouts.index')

@section('title')
    <h1>
        UMKM / Pelapak
        <small>Direktori Usaha Warga</small>
    </h1>
@endsection

@section('breadcrumb')
    <li class="active">UMKM / Pelapak</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')
    @include('admin.layouts.components.konfirmasi_hapus')

    @include('lapak::backend.navigasi', $navigasi)

    <div class="box box-info">
        <div class="box-header with-border">
            <x-tambah-button modal="true" :url="'lapak_admin/pelapak_form/' . ($main->id ?? '')" />
            <x-hapus-button :url="'lapak_admin/pelapak_delete_all'" :confirmDelete="true" :selectData="true" />
            @php
                $listCetakUnduh = [
                    ['url' => 'lapak_admin/pelapak/dialog/cetak', 'modal' => true, 'judul' => 'Cetak', 'icon' => 'fa fa-print'],
                    ['url' => 'lapak_admin/pelapak/dialog/unduh', 'modal' => true, 'judul' => 'Unduh', 'icon' => 'fa fa-download'],
                ];
            @endphp
            <x-split-button judul="Cetak/Unduh" :list="$listCetakUnduh" :icon="'fa fa-arrow-circle-down'" :type="'bg-purple'" :target="true" />
            <a href="{{ site_url('umkm') }}" target="_blank" rel="noopener noreferrer" class="btn btn-social bg-olive btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block" title="Lihat Direktori UMKM di Website">
                <i class="fa fa-external-link"></i> Lihat Direktori Web
            </a>
        </div>
        <form id="mainform" name="mainform" method="post">
            <div class="box-body">
                <div class="row mepet">
                    <div class="col-sm-2">
                        <select class="form-control input-sm select2" id="status" name="status">
                            <option value="">Pilih Status</option>
                            <option value="1" selected>Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <select class="form-control input-sm select2" id="filter_bidang_usaha" name="bidang_usaha">
                            <option value="">Semua Bidang Usaha</option>
                            @foreach ($bidang_usaha ?? [] as $kode => $label)
                                <option value="{{ $kode }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr class="batas">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped dataTable table-hover tabel-daftar" id="tabel-pelapak">
                        <thead class="bg-gray disabled color-palette">
                            <tr>
                                <th><input type="checkbox" id="checkall" /></th>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>Nama Usaha</th>
                                <th>Pemilik (Pelapak)</th>
                                <th>Bidang Usaha</th>
                                <th>Alamat / Lokasi</th>
                                <th>No. Telepon</th>
                                <th>Jumlah Produk</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let tabel_produk = $('#tabel-pelapak').DataTable({
                'processing': true,
                'serverSide': true,
                'autoWidth': false,
                'pageLength': 10,
                'order': [
                    [4, 'desc']
                ],
                'columnDefs': [{
                        'searchable': false,
                        'targets': [0, 1, 2, 8]
                    },
                    {
                        'orderable': false,
                        'targets': [0, 1, 2]
                    },
                    {
                        'className': 'padat',
                        'targets': [0, 1, 7, 8]
                    },
                    {
                        'className': 'aksi',
                        'targets': [2]
                    }
                ],
                'ajax': {
                    'url': "{{ site_url('lapak_admin/pelapak') }}",
                    'method': 'get',
                    'data': function(d) {
                        d.status = $('#status').val();
                        d.bidang_usaha = $('#filter_bidang_usaha').val();
                    }
                },
                'columns': [{
                        data: 'ceklist',
                        class: 'padat',
                        searchable: false,
                        orderable: false
                    },
                    {
                        orderable: false,
                        searchable: false,
                        'data': 'DT_RowIndex'
                    },
                    {
                        data: 'aksi',
                        class: 'aksi',
                        searchable: false,
                        orderable: false
                    },
                    {
                        'data': 'nama_usaha_tampil',
                        'name': 'pelapak.nama_usaha'
                    },
                    {
                        'data': 'pelapak',
                        'name': 'p.nama'
                    },
                    {
                        'data': 'bidang_usaha_tampil',
                        'name': 'pelapak.bidang_usaha'
                    },
                    {
                        'data': 'alamat',
                        'name': 'pelapak.alamat'
                    },
                    {
                        'data': 'telepon'
                    },
                    {
                        'data': 'jumlah'
                    }
                ],
                'language': {
                    'url': "{{ base_url('/assets/bootstrap/js/dataTables.indonesian.lang') }}"
                }
            });

            if (hapus == 0) {
                tabel_produk.column(0).visible(false);
            }

            if (ubah == 0) {
                tabel_produk.column(2).visible(false);
            }

            $('#status, #filter_bidang_usaha').on('select2:select change', function() {
                tabel_produk.ajax.reload();
            });
        });
    </script>
@endpush
