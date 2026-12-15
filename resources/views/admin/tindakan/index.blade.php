@extends('admin.layouts.index')

@section('title')
    <h1>Tindakan Hari Ini<small>Alert yang harus dibereskan pemerintah desa</small></h1>
@endsection

@section('breadcrumb')
    <li class="active">Tindakan Hari Ini</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="row">
        <div class="col-lg-4 col-xs-6">
            <div class="info-box bg-red"><span class="info-box-icon"><i class="fa fa-bell"></i></span>
                <div class="info-box-content"><span class="info-box-text">Perlu Tindakan</span><span class="info-box-number">{{ $ringkasan['total'] }}</span></div>
            </div>
        </div>
        <div class="col-lg-4 col-xs-6">
            <div class="info-box bg-yellow"><span class="info-box-icon"><i class="fa fa-exclamation-triangle"></i></span>
                <div class="info-box-content"><span class="info-box-text">Prioritas Tinggi</span><span class="info-box-number">{{ $ringkasan['tinggi'] }}</span></div>
            </div>
        </div>
        <div class="col-lg-4 col-xs-6">
            <div class="info-box bg-green"><span class="info-box-icon"><i class="fa fa-check"></i></span>
                <div class="info-box-content"><span class="info-box-text">Selesai</span><span class="info-box-number">{{ $ringkasan['selesai'] }}</span></div>
            </div>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr><th>PRIORITAS</th><th>TINDAKAN</th><th>PIC</th><th>STATUS</th><th style="width: 300px;">AKSI</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $item)
                        <tr>
                            <td>
                                @if ($item->prioritas === 'tinggi')
                                    <span class="label label-danger">Tinggi</span>
                                @elseif ($item->prioritas === 'sedang')
                                    <span class="label label-warning">Sedang</span>
                                @else
                                    <span class="label label-default">Rendah</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item->judul }}</strong>
                                @if ($item->deskripsi)
                                    <br><small class="text-muted">{{ $item->deskripsi }}</small>
                                @endif
                                @if ($item->status === 'ditunda' && $item->ditunda_sampai)
                                    <br><small class="text-muted">Ditunda sampai {{ $item->ditunda_sampai->format('d-m-Y') }}</small>
                                @endif
                            </td>
                            <td>
                                {!! form_open(ci_route('tindakan.tugaskan', $item->id), 'class="form-inline"') !!}
                                    <select name="pic_user_id" class="form-control input-sm" onchange="this.form.submit()">
                                        <option value="">-- Belum ada PIC --</option>
                                        @foreach ($list_user as $user)
                                            <option value="{{ $user->id }}" @selected($item->pic_user_id == $user->id)>{{ $user->nama }}</option>
                                        @endforeach
                                    </select>
                                {!! form_close() !!}
                            </td>
                            <td>
                                @if ($item->status === 'selesai')
                                    <span class="label label-success">Selesai</span>
                                @elseif ($item->status === 'dikerjakan')
                                    <span class="label label-primary">Dikerjakan</span>
                                @elseif ($item->status === 'ditunda')
                                    <span class="label label-default">Ditunda</span>
                                @else
                                    <span class="label label-warning">Baru</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->status !== 'selesai')
                                    @if ($item->url)
                                        <a href="{{ site_url($item->url) }}" class="btn btn-xs btn-primary"><i class="fa fa-arrow-right"></i> Kerjakan di Modul Sumber</a>
                                    @endif
                                    {!! form_open(ci_route('tindakan.kerjakan', $item->id), 'style="display:inline;"') !!}
                                        <button type="submit" class="btn btn-xs btn-info">Mulai Kerjakan</button>
                                    {!! form_close() !!}
                                    {!! form_open(ci_route('tindakan.tunda', $item->id), 'style="display:inline;"') !!}
                                        <input type="hidden" name="hari" value="3">
                                        <button type="submit" class="btn btn-xs btn-default">Tunda 3 Hari</button>
                                    {!! form_close() !!}
                                    {!! form_open(ci_route('tindakan.selesai', $item->id), 'style="display:inline;"') !!}
                                        <button type="submit" class="btn btn-xs btn-success"><i class="fa fa-check"></i> Selesai</button>
                                    {!! form_close() !!}
                                @else
                                    <small class="text-muted">Selesai {{ $item->tgl_selesai?->format('d-m-Y H:i') }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Tidak ada tindakan yang perlu perhatian saat ini. Kerja bagus.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p class="text-muted">Tombol Selesai hanya berhasil bila kondisi di modul sumbernya sudah benar-benar beres (misal permohonan surat sudah diproses, DTKS sudah tidak draft lagi). Alert yang sumbernya sudah beres akan tertutup otomatis.</p>
        </div>
    </div>
@endsection
