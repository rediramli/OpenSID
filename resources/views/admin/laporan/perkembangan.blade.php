@extends('admin.layouts.index')

@section('title')
    <h1>
        Laporan Perkembangan Penduduk
    </h1>
@endsection

@section('breadcrumb')
    <li class="active">Laporan Perkembangan Penduduk</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Rincian Data Periode {{ getBulan($bulan_mulai) }} {{ $tahun_mulai }} s.d. {{ getBulan($bulan_selesai) }} {{ $tahun_selesai }}</h3>
                </div>
                <div class="box-body">
                    <form method="get" action="{{ ci_route('laporan.perkembangan') }}" class="form-inline">
                        <div class="form-group">
                            <label for="bulan_mulai">Mulai</label>
                            <select class="form-control input-sm" name="bulan_mulai" id="bulan_mulai">
                                @foreach (bulan() as $no_bulan => $nama_bulan)
                                    <option value="{{ $no_bulan }}" @selected($bulan_mulai == $no_bulan)>{{ $nama_bulan }}</option>
                                @endforeach
                            </select>
                            <select class="form-control input-sm" name="tahun_mulai">
                                @for ($t = date('Y'); $t >= $tahun_lengkap; $t--)
                                    <option value="{{ $t }}" @selected($tahun_mulai == $t)>{{ $t }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="bulan_selesai">Selesai</label>
                            <select class="form-control input-sm" name="bulan_selesai" id="bulan_selesai">
                                @foreach (bulan() as $no_bulan => $nama_bulan)
                                    <option value="{{ $no_bulan }}" @selected($bulan_selesai == $no_bulan)>{{ $nama_bulan }}</option>
                                @endforeach
                            </select>
                            <select class="form-control input-sm" name="tahun_selesai">
                                @for ($t = date('Y'); $t >= $tahun_lengkap; $t--)
                                    <option value="{{ $t }}" @selected($tahun_selesai == $t)>{{ $t }}</option>
                                @endfor
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm btn-info"><i class="fa fa-search"></i> Tampilkan</button>
                    </form>

                    <div class="table-responsive" style="margin-top: 15px;">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-gray">
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th class="text-center">Periode (Bulan)</th>
                                    <th class="text-center">Awal</th>
                                    <th class="text-center">Lahir</th>
                                    <th class="text-center">Datang</th>
                                    <th class="text-center">Meninggal</th>
                                    <th class="text-center">Pindah</th>
                                    <th class="text-center">Hilang</th>
                                    <th class="text-center">Akhir</th>
                                    <th class="text-center">Perubahan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($baris as $index => $item)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $item['periode'] }}</td>
                                        <td class="text-right">{{ number_format($item['awal'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['lahir'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['datang'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['meninggal'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['pindah'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['hilang'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['akhir'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['perubahan'], 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">Tidak ada data pada periode pilihan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray">
                                    <th colspan="2" class="text-center">JUMLAH</th>
                                    <th class="text-right">{{ number_format($total['awal'], 0, ',', '.') }}</th>
                                    <th class="text-right">{{ number_format($total['lahir'], 0, ',', '.') }}</th>
                                    <th class="text-right">{{ number_format($total['datang'], 0, ',', '.') }}</th>
                                    <th class="text-right">{{ number_format($total['meninggal'], 0, ',', '.') }}</th>
                                    <th class="text-right">{{ number_format($total['pindah'], 0, ',', '.') }}</th>
                                    <th class="text-right">{{ number_format($total['hilang'], 0, ',', '.') }}</th>
                                    <th class="text-right">{{ number_format($total['akhir'], 0, ',', '.') }}</th>
                                    <th class="text-right">{{ number_format($total['perubahan'], 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <p class="text-muted">Jumlah kolom Awal adalah penduduk awal bulan pertama pada periode pilihan, dan Jumlah kolom Akhir adalah penduduk akhir bulan terakhir. Keduanya tidak dijumlahkan per baris supaya tidak berlipat.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
