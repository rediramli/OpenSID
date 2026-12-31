@include('admin.layouts.components.asset_datatables')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Data Kejadian Bencana
        <small>Daftar Kejadian</small>
    </h1>
@endsection

@section('breadcrumb')
    <li class="active">Data Kejadian Bencana</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')
    <div class="box box-info">
        <div class="box-header with-border">
            @if (can('u'))
                <a href="{{ ci_route('kejadian_bencana.form') }}" class="btn btn-social btn-success btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block"><i class="fa fa-plus"></i> Tambah</a>
            @endif
            @if (can('h'))
                <a href="#confirm-delete" title="Hapus Data" onclick="deleteAllBox('mainform', '{{ ci_route('kejadian_bencana.delete') }}')" class="btn btn-social btn-danger btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block hapus-terpilih"><i class='fa fa-trash-o'></i> Hapus</a>
            @endif
            <div class="pull-right">
                <select id="filter-status" class="form-control input-sm">
                    <option value="">Semua Status</option>
                    @foreach (\Modules\KejadianBencana\Enums\StatusKejadianEnum::all() as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        {!! form_open(null, 'id="mainform" name="mainform"') !!}
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabeldata">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkall" /></th>
                            <th class="padat">NO</th>
                            <th class="padat">AKSI</th>
                            <th>JUDUL</th>
                            <th>JENIS BENCANA</th>
                            <th class="padat">WAKTU</th>
                            <th class="padat">STATUS</th>
                            <th class="padat">TERDAMPAK</th>
                            <th class="padat">JALAN TERPUTUS</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        </form>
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
                    url: "{{ ci_route('kejadian_bencana.datatables') }}",
                    data: function(d) {
                        d.status = $('#filter-status').val();
                    }
                },
                columns: [{
                        data: 'ceklist',
                        class: 'padat',
                        searchable: false,
                        orderable: false
                    },
                    {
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
                        data: 'judul',
                        name: 'judul',
                        searchable: true,
                        orderable: true
                    },
                    {
                        data: 'jenis_bencana',
                        name: 'jenis_bencana',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'waktu_kejadian',
                        name: 'waktu_kejadian',
                        searchable: false,
                        orderable: true
                    },
                    {
                        data: 'status',
                        name: 'status',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'jumlah_terdampak',
                        name: 'jumlah_terdampak',
                        searchable: false,
                        orderable: true
                    },
                    {
                        data: 'jalan_terputus',
                        name: 'jalan_terputus',
                        searchable: false,
                        orderable: false
                    },
                ],
                order: [
                    [5, 'desc']
                ]
            });

            $('#filter-status').on('change', function() {
                TableData.ajax.reload();
            });

            if (hapus == 0) {
                TableData.column(0).visible(false);
            }

            if (ubah == 0) {
                TableData.column(2).visible(false);
            }
        });
    </script>
@endpush
