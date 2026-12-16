@extends('admin.layouts.index')

@section('title')
    <h1>{{ setting('sebutan_dtks') }}<small>Estimasi Lokal Desil</small></h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ ci_route('dtks') }}">DTKS</a></li>
    <li class="active">Estimasi Desil</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="alert alert-warning">
        <i class="fa fa-exclamation-triangle"></i>
        Ini <strong>estimasi lokal</strong> dari data kuisioner yang terkumpul di desa — perbandingan antar-keluarga di desa ini saja,
        <strong>bukan desil resmi BPS</strong>. Desil resmi hanya dari BPS/Kemensos lewat SIKS-NG dan bisa berbeda.
    </div>

    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title">Statistik per Kelompok Desil</h3>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr><th class="padat">NO</th><th>KELOMPOK DESIL</th><th>JUMLAH</th><th>PERSEN</th></tr>
                </thead>
                <tbody>
                    @foreach ($ringkasan ?? [] as $item)
                        <tr @if (($desil_terpilih ?? 0) === $item['desil']) class="active" @endif>
                            <td class="padat">{{ $item['desil'] }}</td>
                            <td>Desil {{ $item['desil'] }}</td>
                            <td>
                                <a href="{{ ci_route('dtks.estimasi_desil') }}?desil={{ $item['desil'] }}">{{ $item['jumlah'] }}</a>
                            </td>
                            <td>{{ rtrim(rtrim(number_format($item['persen'], 2, ',', '.'), '0'), ',') }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="text-muted">Klik angka jumlah untuk menampilkan daftar KK pada desil tersebut, sama seperti pola klik angka di statistik penduduk.</p>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-header with-border">
            <a href="{{ ci_route('dtks.estimasi_desil.ekspor') }}" class="btn btn-sm btn-success pull-right">
                <i class="fa fa-download"></i> Ekspor CSV
            </a>
            <h3 class="box-title">
                Hasil Estimasi per Keluarga ({{ count($hasil) }} KK)
                @if (($desil_terpilih ?? 0) >= 1)
                    &middot; Desil {{ $desil_terpilih }}
                    <a href="{{ ci_route('dtks.estimasi_desil') }}" class="btn btn-xs btn-default">Tampilkan Semua</a>
                @endif
            </h3>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr><th class="padat">NO</th><th>NO. KK</th><th>KEPALA KELUARGA</th><th>SKOR ESTIMASI</th><th>DESIL ESTIMASI</th></tr>
                </thead>
                <tbody>
                    @forelse ($hasil as $i => $item)
                        <tr>
                            <td class="padat">{{ $i + 1 }}</td>
                            <td>{{ $item['no_kk'] }}</td>
                            <td>{{ $item['nama_kepala'] }}</td>
                            <td>{{ rtrim(rtrim(number_format((float) $item['skor'], 1, ',', '.'), '0'), ',') }}</td>
                            <td>
                                @if ($item['desil_estimasi'] <= 4)
                                    <span class="label label-danger">Desil {{ $item['desil_estimasi'] }}</span>
                                @elseif ($item['desil_estimasi'] <= 6)
                                    <span class="label label-warning">Desil {{ $item['desil_estimasi'] }}</span>
                                @else
                                    <span class="label label-success">Desil {{ $item['desil_estimasi'] }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data DTKS untuk diestimasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p class="text-muted">Skor terendah = Desil 1 (termiskin secara relatif di desa ini). Pembagian NTILE(10) atas seluruh KK yang sudah terdata.</p>
        </div>
    </div>
@endsection
