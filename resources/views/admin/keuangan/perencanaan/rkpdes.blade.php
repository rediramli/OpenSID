@include('admin.layouts.components.asset_datatables')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Perencanaan Keuangan
        <small>Matriks RKPDes</small>
    </h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ ci_route('keuangan.perencanaan') }}">Perencanaan</a></li>
    <li class="active">Matriks RKPDes</li>
@endsection

@php
    $rupiah = static fn ($nilai) => 'Rp ' . number_format((int) $nilai, 0, ',', '.');
@endphp

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.keuangan.perencanaan._tabs')
        </div>
        <div class="box-header with-border">
            <form method="get" action="{{ ci_route('keuangan.perencanaan.rkpdes') }}" class="form-inline">
                <div class="form-group">
                    <label for="tahun">Tahun Anggaran</label>
                    <select id="tahun" name="tahun" class="form-control input-sm select2" onchange="this.form.submit()">
                        @foreach ($daftar_tahun as $item)
                            <option value="{{ $item }}" @selected($item == $tahun)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <a href="{{ ci_route('keuangan.perencanaan.rkpdes.ekspor') . '?tahun=' . $tahun }}" class="btn btn-social bg-purple btn-sm pull-right" target="_blank">
                    <i class="fa fa-download"></i> Ekspor CSV
                </a>
            </form>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="info-box bg-aqua">
                        <span class="info-box-icon"><i class="fa fa-money"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Pagu Indikatif</span>
                            <span class="info-box-number">{{ $rupiah($rekap['total_pagu']) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-green">
                        <span class="info-box-icon"><i class="fa fa-check"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Usulan Diterima</span>
                            <span class="info-box-number">{{ $rupiah($rekap['total_usulan']) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box {{ $rekap['selisih'] < 0 ? 'bg-red' : 'bg-yellow' }}">
                        <span class="info-box-icon"><i class="fa fa-balance-scale"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Selisih Pagu - Usulan</span>
                            <span class="info-box-number">{{ $rupiah($rekap['selisih']) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <h4>Rekap per Bidang</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="bg-gray disabled color-palette">
                        <tr>
                            <th>BIDANG</th>
                            <th class="padat">JUMLAH USULAN</th>
                            <th class="padat">TOTAL PERKIRAAN BIAYA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bidang as $kode => $label)
                            @php $item = $rekap['bidang'][$kode] ?? null; @endphp
                            <tr>
                                <td>{{ $label }}</td>
                                <td class="padat">{{ $item['jumlah'] ?? 0 }}</td>
                                <td class="padat">{{ $rupiah($item['total'] ?? 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h4>Pagu vs Usulan per Sumber Dana</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="bg-gray disabled color-palette">
                        <tr>
                            <th>SUMBER DANA</th>
                            <th class="padat">PAGU INDIKATIF</th>
                            <th class="padat">USULAN DITERIMA</th>
                            <th class="padat">SELISIH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sumber_dana as $kode => $label)
                            @php
                                $paguSumber = (int) ($pagu->firstWhere('sumber_dana', $kode)->pagu ?? 0);
                                $usulanSumber = (int) ($rekap['sumber_dana'][$kode]['total'] ?? 0);
                            @endphp
                            <tr>
                                <td>{{ $label }}</td>
                                <td class="padat">{{ $rupiah($paguSumber) }}</td>
                                <td class="padat">{{ $rupiah($usulanSumber) }}</td>
                                <td class="padat">{{ $rupiah($paguSumber - $usulanSumber) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h4>Daftar Usulan Diterima (Urut Prioritas)</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-gray disabled color-palette">
                        <tr>
                            <th class="padat">NO</th>
                            <th>BIDANG</th>
                            <th>NAMA KEGIATAN</th>
                            <th>LOKASI</th>
                            <th class="padat">VOLUME</th>
                            <th class="padat">BIAYA</th>
                            <th>SUMBER DANA</th>
                            <th class="padat">PRIORITAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usulan as $item)
                            <tr>
                                <td class="padat">{{ $loop->iteration }}</td>
                                <td>{{ $bidang[$item->bidang] ?? '-' }}</td>
                                <td>{{ $item->nama_kegiatan }}</td>
                                <td>{{ $item->lokasi ?: '-' }}</td>
                                <td class="padat">{{ $item->volume ? $item->volume . ' ' . ($item->satuan ?? '') : '-' }}</td>
                                <td class="padat">{{ $rupiah($item->perkiraan_biaya) }}</td>
                                <td>{{ $sumber_dana[$item->sumber_dana] ?? $item->sumber_dana }}</td>
                                <td class="padat">{{ $item->prioritas }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">Belum ada usulan berstatus diterima untuk tahun {{ $tahun }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
