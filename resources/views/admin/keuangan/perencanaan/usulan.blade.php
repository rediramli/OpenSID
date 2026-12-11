@include('admin.layouts.components.asset_datatables')
@include('admin.layouts.components.asset_validasi')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Perencanaan Keuangan
        <small>Bank Usulan</small>
    </h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ ci_route('keuangan.perencanaan') }}">Perencanaan</a></li>
    <li class="active">Bank Usulan</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')
    @include('admin.layouts.components.konfirmasi_hapus')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.keuangan.perencanaan._tabs')
        </div>
        <div class="box-header with-border">
            <x-tambah-button modal="true" :url="'keuangan/perencanaan/usulan_form'" />
        </div>
        <div class="box-body">
            <div class="row mepet">
                <div class="col-sm-2">
                    <select id="tahun" class="form-control input-sm select2">
                        @foreach ($daftar_tahun as $item)
                            <option value="{{ $item }}" @selected($item == $tahun)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3">
                    <select id="bidang" class="form-control input-sm select2">
                        <option value="">Semua Bidang</option>
                        @foreach ($bidang as $kode => $label)
                            <option value="{{ $kode }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-2">
                    <select id="status" class="form-control input-sm select2">
                        <option value="">Semua Status</option>
                        @foreach ($status as $kode => $label)
                            <option value="{{ $kode }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <hr class="batas">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabeldata">
                    <thead>
                        <tr>
                            <th class="padat">NO</th>
                            <th class="padat">AKSI</th>
                            <th>TAHUN</th>
                            <th>BIDANG</th>
                            <th>NAMA KEGIATAN</th>
                            <th>ASAL USULAN</th>
                            <th>LOKASI</th>
                            <th>VOLUME</th>
                            <th>PERKIRAAN BIAYA</th>
                            <th>SUMBER DANA</th>
                            <th>PRIORITAS</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var TableData = $('#tabeldata').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ ci_route('keuangan.perencanaan.usulan.datatables') }}",
                    data: function(req) {
                        req.tahun = $('#tahun').val();
                        req.bidang = $('#bidang').val();
                        req.status = $('#status').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', class: 'padat', searchable: false, orderable: false },
                    { data: 'aksi', class: 'aksi', searchable: false, orderable: false },
                    { data: 'tahun' },
                    { data: 'nama_bidang' },
                    { data: 'nama_kegiatan' },
                    { data: 'asal_usulan', defaultContent: '-' },
                    { data: 'lokasi', defaultContent: '-' },
                    {
                        data: null,
                        render: function(data) {
                            if (!data.volume) return '-';
                            return data.volume + ' ' + (data.satuan || '');
                        }
                    },
                    { data: 'perkiraan_biaya' },
                    { data: 'nama_sumber' },
                    { data: 'prioritas' },
                    { data: 'nama_status' }
                ],
                order: [[2, 'desc']]
            });

            $('#tahun, #bidang, #status').on('change', function() {
                TableData.ajax.reload();
            });
        });
    </script>
@endpush
