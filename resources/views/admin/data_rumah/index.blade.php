@include('admin.layouts.components.asset_datatables')
@extends('admin.layouts.index')

@section('title')
    <h1>Data Rumah<small>Daftar Rumah/Bangunan Permukiman Desa</small></h1>
@endsection

@section('breadcrumb')
    <li class="active">Data Rumah</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="row">
        <div class="col-lg-3 col-xs-6">
            <div class="info-box bg-green">
                <span class="info-box-icon"><i class="fa fa-home"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Rumah</span>
                    <span class="info-box-number">{{ $statistik->sum() }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <div class="info-box bg-blue">
                <span class="info-box-icon"><i class="fa fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Berpenghuni</span>
                    <span class="info-box-number">{{ $statistik->get('berpenghuni') }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <div class="info-box bg-yellow">
                <span class="info-box-icon"><i class="fa fa-bed"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Kosong (Sementara + Permanen)</span>
                    <span class="info-box-number">{{ $statistik->get('kosong_sementara') + $statistik->get('kosong_permanen') }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Rusak / Tidak Layak Huni</span>
                    <span class="info-box-number">{{ $statistik->get('rusak_tidak_layak') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.layouts.components.buttons.tambah', ['url' => "data_rumah/form"])
        </div>
        <div class="box-body">
            <div class="row mepet">
                <div class="col-sm-3">
                    <select class="form-control input-sm select2" id="status_hunian" name="status_hunian">
                        <option value="">Semua Status Hunian</option>
                        @foreach ($status_hunian as $kode => $label)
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
                            <th>FOTO</th>
                            <th>NOMOR / ALAMAT</th>
                            <th>WILAYAH</th>
                            <th>STATUS HUNIAN</th>
                            <th>PEMILIK / PENANGGUNG JAWAB</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    @include('admin.layouts.components.konfirmasi_hapus')
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var TableData = $('#tabeldata').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ ci_route('data_rumah.datatables') }}",
                    data: function(req) {
                        req.status_hunian = $('#status_hunian').val();
                    },
                },
                columns: [{
                        data: 'DT_RowIndex',
                        class: 'padat',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'aksi',
                        class: 'aksi',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'foto_tampil',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'alamat',
                        name: 'alamat',
                        searchable: true,
                        orderable: true
                    },
                    {
                        data: 'wilayah_tampil',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'status_hunian',
                        name: 'status_hunian',
                        searchable: true,
                        orderable: true,
                        class: 'padat'
                    },
                    {
                        data: 'pemilik_tampil',
                        searchable: false,
                        orderable: false
                    },
                ],
                order: [
                    [3, 'asc']
                ],
            });

            $('#status_hunian').on('select2:select change', function() {
                TableData.ajax.reload();
            });
        });
    </script>
@endpush
