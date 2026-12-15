@extends('admin.layouts.index')

@section('title')
    <h1>Tim Redaksi<small>Kalender Editorial &amp; Jadwal Penerbitan</small></h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ ci_route('web.kalender') }}">Kalender Editorial</a></li>
    <li class="active">Tim Redaksi</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="box box-info">
        <div class="box-header with-border">
            <x-btn-button judul="Kembali ke Daftar Artikel" icon="fa fa-reply" type="bg-default" :url="ci_route('web')" />
            <h3 class="box-title">Artikel Terjadwal Terbit</h3>
        </div>
        <div class="box-body table-responsive">
            @if ($terjadwal->isEmpty())
                <p class="text-muted">Belum ada artikel terjadwal.</p>
            @else
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr><th>Tanggal Terbit</th><th>Judul</th><th>Status Redaksi</th><th>Penulis</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($terjadwal as $row)
                            <tr>
                                <td>{{ tgl_indo2($row->tgl_upload) }}</td>
                                <td>{{ $row->judul }}</td>
                                <td>{{ $row->status_redaksi_label }}</td>
                                <td>{{ $row->author->nama ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Antrean Disetujui (menunggu terbit)</h3></div>
                <div class="box-body table-responsive">
                    @if ($antrean->isEmpty())
                        <p class="text-muted">Tidak ada artikel dalam antrean.</p>
                    @else
                        <table class="table table-bordered table-hover">
                            <thead><tr><th>Judul</th><th>Tanggal Posting</th></tr></thead>
                            <tbody>
                                @foreach ($antrean as $row)
                                    <tr><td>{{ $row->judul }}</td><td>{{ tgl_indo2($row->tgl_upload) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box box-warning">
                <div class="box-header with-border"><h3 class="box-title">Sedang Diperiksa Editor</h3></div>
                <div class="box-body table-responsive">
                    @if ($sedang_diperiksa->isEmpty())
                        <p class="text-muted">Tidak ada artikel yang sedang diperiksa.</p>
                    @else
                        <table class="table table-bordered table-hover">
                            <thead><tr><th>Judul</th><th>Penulis</th></tr></thead>
                            <tbody>
                                @foreach ($sedang_diperiksa as $row)
                                    <tr><td>{{ $row->judul }}</td><td>{{ $row->author->nama ?? '-' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
