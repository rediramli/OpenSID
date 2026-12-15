@include('admin.layouts.components.asset_validasi')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Perencanaan Keuangan
        <small>RAB Usulan</small>
    </h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ ci_route('keuangan.perencanaan') }}">Perencanaan</a></li>
    <li><a href="{{ ci_route('keuangan.perencanaan.usulan') }}">Bank Usulan</a></li>
    <li class="active">RAB</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')
    @include('admin.layouts.components.konfirmasi_hapus')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.keuangan.perencanaan._tabs')
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8">
                    <h4 style="margin-top: 0;">{{ $usulan->nama_kegiatan }}</h4>
                    <p class="text-muted">
                        {{ $bidang[$usulan->bidang] ?? '-' }} &middot; Tahun {{ $usulan->tahun }} &middot;
                        {{ $sumber_dana[$usulan->sumber_dana] ?? $usulan->sumber_dana }} &middot;
                        Lokasi: {{ $usulan->lokasi ?? '-' }} &middot;
                        Status: {{ $status[$usulan->status] ?? '-' }}
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-blue">
                        <div class="info-box-content">
                            <span class="info-box-text">Total RAB</span>
                            <span class="info-box-number">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            <small>Perkiraan usulan: Rp {{ number_format((int) $usulan->perkiraan_biaya, 0, ',', '.') }}
                                (selisih Rp {{ number_format($selisih, 0, ',', '.') }})</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group pull-right">
                <a href="{{ ci_route('keuangan.perencanaan.rab.ekspor', $usulan->id) }}" class="btn btn-sm btn-success">
                    <i class="fa fa-download"></i> Ekspor CSV RAB
                </a>
            </div>
            <div class="clearfix"></div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabel-rab">
                    <thead>
                        <tr>
                            <th class="padat">NO</th>
                            <th>KODE REKENING</th>
                            <th>URAIAN BELANJA</th>
                            <th>SATUAN</th>
                            <th>VOLUME</th>
                            <th>HARGA SATUAN</th>
                            <th>JUMLAH</th>
                            <th>KETERANGAN</th>
                            <th class="padat">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $i => $item)
                            <tr>
                                <td class="padat">{{ $i + 1 }}</td>
                                <td>{{ $item->kode_rekening ?? '-' }}</td>
                                <td>{{ $item->uraian }}</td>
                                <td>{{ $item->satuan ?? '-' }}</td>
                                <td class="text-right">{{ rtrim(rtrim(number_format((float) $item->volume, 2, ',', '.'), '0'), ',') }}</td>
                                <td class="text-right">Rp {{ number_format((int) $item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format((int) $item->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td class="padat">
                                    <button type="button" class="btn btn-xs btn-warning" title="Ubah" onclick="isiFormRab({{ $item->id }}, '{{ addslashes($item->kode_rekening ?? '') }}', '{{ addslashes($item->uraian) }}', '{{ addslashes($item->satuan ?? '') }}', '{{ $item->volume }}', '{{ $item->harga_satuan }}', '{{ addslashes($item->keterangan ?? '') }}')">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <a href="{{ ci_route('keuangan.perencanaan.rab.hapus', $item->id) }}" class="btn btn-xs btn-danger" title="Hapus" onclick="return confirm('Yakin menghapus rincian RAB ini?')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">Belum ada rincian RAB. Tambahkan lewat form di bawah.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-right">TOTAL RAB</th>
                            <th class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <hr>
            <h4 id="judul-form-rab">Tambah Rincian RAB</h4>
            {!! form_open(ci_route('keuangan.perencanaan.rab.simpan'), 'class="form-horizontal" id="form-rab"') !!}
            <input type="hidden" name="usulan_id" value="{{ $usulan->id }}">
            <input type="hidden" name="rab_id" id="rab_id" value="">
            <div class="form-group">
                <label class="col-sm-2 control-label" for="kode_rekening">Kode Rekening</label>
                <div class="col-sm-4">
                    <input type="text" name="kode_rekening" id="kode_rekening" class="form-control input-sm" maxlength="50" placeholder="Mis. 5.2.1.01 (sesuai Permendagri 20/2018)">
                </div>
                <label class="col-sm-2 control-label" for="uraian">Uraian Belanja</label>
                <div class="col-sm-4">
                    <input type="text" name="uraian" id="uraian" class="form-control input-sm required" maxlength="255" placeholder="Uraian barang/jasa/pekerjaan">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-2 control-label" for="volume">Volume</label>
                <div class="col-sm-4">
                    <input type="text" name="volume" id="volume" class="form-control input-sm required" placeholder="Mis. 10">
                </div>
                <label class="col-sm-2 control-label" for="satuan">Satuan</label>
                <div class="col-sm-4">
                    <input type="text" name="satuan" id="satuan" class="form-control input-sm" maxlength="50" placeholder="Mis. m2, unit, paket">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-2 control-label" for="harga_satuan">Harga Satuan (Rp)</label>
                <div class="col-sm-4">
                    <input type="text" name="harga_satuan" id="harga_satuan" class="form-control input-sm number" placeholder="0">
                </div>
                <label class="col-sm-2 control-label" for="keterangan">Keterangan</label>
                <div class="col-sm-4">
                    <input type="text" name="keterangan" id="keterangan" class="form-control input-sm" maxlength="255">
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Simpan RAB</button>
                    <button type="button" class="btn btn-sm btn-default" onclick="resetFormRab()">Batal/Ubah ke Tambah</button>
                </div>
            </div>
            {!! form_close() !!}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function isiFormRab(id, kode, uraian, satuan, volume, harga, keterangan) {
            document.getElementById('rab_id').value = id;
            document.getElementById('kode_rekening').value = kode;
            document.getElementById('uraian').value = uraian;
            document.getElementById('satuan').value = satuan;
            document.getElementById('volume').value = volume;
            document.getElementById('harga_satuan').value = harga;
            document.getElementById('keterangan').value = keterangan;
            document.getElementById('judul-form-rab').innerText = 'Ubah Rincian RAB';
            document.getElementById('uraian').focus();
        }
        function resetFormRab() {
            document.getElementById('form-rab').reset();
            document.getElementById('rab_id').value = '';
            document.getElementById('judul-form-rab').innerText = 'Tambah Rincian RAB';
        }
    </script>
@endpush
