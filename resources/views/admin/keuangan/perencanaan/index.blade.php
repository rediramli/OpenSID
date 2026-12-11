@include('admin.layouts.components.asset_datatables')
@include('admin.layouts.components.asset_validasi')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Perencanaan Keuangan
        <small>Pagu Indikatif</small>
    </h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ ci_route('keuangan.perencanaan') }}">Perencanaan</a></li>
    <li class="active">Pagu Indikatif</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')
    @include('admin.layouts.components.konfirmasi_hapus')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.keuangan.perencanaan._tabs')
        </div>
        <div class="box-header with-border">
            <x-tambah-button modal="true" :url="'keuangan/perencanaan/pagu_form'" />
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
            </div>
            <hr class="batas">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabeldata">
                    <thead>
                        <tr>
                            <th class="padat">NO</th>
                            <th class="padat">AKSI</th>
                            <th>TAHUN</th>
                            <th>SUMBER DANA</th>
                            <th>PAGU INDIKATIF</th>
                            <th>KETERANGAN</th>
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
                    url: "{{ ci_route('keuangan.perencanaan.pagu.datatables') }}",
                    data: function(req) {
                        req.tahun = $('#tahun').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', class: 'padat', searchable: false, orderable: false },
                    { data: 'aksi', class: 'aksi', searchable: false, orderable: false },
                    { data: 'tahun' },
                    { data: 'nama_sumber' },
                    { data: 'pagu' },
                    { data: 'keterangan', defaultContent: '-' }
                ],
                order: [[2, 'desc']]
            });

            $('#tahun').on('change', function() {
                TableData.ajax.reload();
            });
        });
    </script>
@endpush
