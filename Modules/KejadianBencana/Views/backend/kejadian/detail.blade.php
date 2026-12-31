@extends('admin.layouts.index')
@include('admin.layouts.components.asset_validasi')

@section('title')
    <h1>
        Detail Kejadian Bencana
        <small>{{ $kejadian->judul }}</small>
    </h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ ci_route('kejadian_bencana') }}">Data Kejadian Bencana</a></li>
    <li class="active">Detail</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.layouts.components.tombol_kembali', ['url' => ci_route('kejadian_bencana'), 'label' => 'Data Kejadian Bencana'])
            @if (can('u'))
                <a href="{{ ci_route('kejadian_bencana.form', $kejadian->id) }}" class="btn btn-social btn-warning btn-sm pull-right"><i class="fa fa-pencil"></i> Ubah</a>
            @endif
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8">
                    <table class="table table-bordered">
                        <tr><th width="220">Judul</th><td>{{ $kejadian->judul }}</td></tr>
                        <tr><th>Jenis Bencana</th><td>{{ $kejadian->jenis_label ?? $kejadian->jenis_bencana }}</td></tr>
                        <tr><th>Status</th><td>{{ $kejadian->status_label ?? $kejadian->status }}</td></tr>
                        <tr><th>Waktu Kejadian</th><td>{{ tgl_indo2($kejadian->waktu_kejadian) }}</td></tr>
                        @if ($kejadian->waktu_selesai)
                            <tr><th>Waktu Selesai</th><td>{{ tgl_indo2($kejadian->waktu_selesai) }}</td></tr>
                        @endif
                        <tr><th>Lokasi</th><td>{{ trim(($kejadian->dusun ? setting('sebutan_dusun') . ' ' . $kejadian->dusun . ' ' : '') . ($kejadian->rw ? 'RW ' . $kejadian->rw . ' ' : '') . ($kejadian->rt ? 'RT ' . $kejadian->rt : '')) }} {{ $kejadian->alamat }}</td></tr>
                        @if ($kejadian->latitude && $kejadian->longitude)
                            <tr><th>Koordinat</th><td>{{ $kejadian->latitude }}, {{ $kejadian->longitude }}</td></tr>
                        @endif
                        <tr><th>Terdampak</th><td>{{ $kejadian->jumlah_terdampak }} jiwa</td></tr>
                        <tr><th>Korban</th><td>Meninggal: {{ $kejadian->korban_meninggal }}, Luka: {{ $kejadian->korban_luka }}, Mengungsi: {{ $kejadian->korban_mengungsi }}</td></tr>
                        <tr><th>Kerusakan</th><td>Rumah: {{ $kejadian->rumah_rusak }}, Fasilitas: {{ $kejadian->fasilitas_rusak }}, Jalan terputus: {{ $kejadian->jalan_terputus ? 'Ya' : 'Tidak' }}</td></tr>
                        <tr><th>Keterangan</th><td>{{ $kejadian->keterangan }}</td></tr>
                        @if ($kejadian->sumber_data)
                            <tr><th>Sumber Data Pemantauan</th><td>{{ $kejadian->sumber_data }}</td></tr>
                        @endif
                        <tr><th>Terakhir Diperbarui</th><td>{{ tgl_indo2($kejadian->updated_at) }}</td></tr>
                    </table>
                </div>
                <div class="col-md-4">
                    @if ($kejadian->url_foto)
                        <img src="{{ $kejadian->url_foto }}" class="img-responsive" alt="Foto kondisi lapangan">
                    @endif
                </div>
            </div>

            <h4>Kebutuhan & Penyaluran Bantuan</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr><th>JENIS BANTUAN</th><th class="padat">JUMLAH</th><th>STATUS PENYALURAN</th><th>KETERANGAN</th><th class="padat">AKSI</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($kejadian->bantuan as $bantuan)
                            <tr>
                                <td>{{ $bantuan->jenis_bantuan }}</td>
                                <td class="padat">{{ rtrim(rtrim(number_format($bantuan->jumlah, 2, ',', '.'), '0'), ',') }} {{ $bantuan->satuan }}</td>
                                <td>{{ $bantuan->status_label ?? $bantuan->status_penyaluran }}</td>
                                <td>{{ $bantuan->keterangan }}</td>
                                <td class="padat">
                                    @if (can('h'))
                                        <a href="{{ ci_route('kejadian_bencana.bantuan.delete', $bantuan->id) }}" class="btn btn-danger btn-xs" title="Hapus" onclick="return confirm('Yakin menghapus kebutuhan bantuan ini?')"><i class="fa fa-trash"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Belum ada kebutuhan bantuan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (can('u'))
                {!! form_open(ci_route('kejadian_bencana.bantuan.store', $kejadian->id), 'id="bantuan"') !!}
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Jenis Bantuan</label>
                            <input type="text" name="jenis_bantuan" class="form-control input-sm required" placeholder="Makanan, tenda, obat, ...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" step="0.01" min="0" name="jumlah" class="form-control input-sm" value="0">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Satuan</label>
                            <input type="text" name="satuan" class="form-control input-sm" placeholder="paket, unit, ...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Status Penyaluran</label>
                            <select class="form-control select2" name="status_penyaluran">
                                @foreach ($status_penyaluran as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan_bantuan" class="form-control input-sm">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-social btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Kebutuhan</button>
                </form>
            @endif

            <h4>Riwayat Pembaruan</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr><th class="padat">WAKTU</th><th>STATUS</th><th class="padat">TERDAMPAK</th><th class="padat">MENINGGAL</th><th class="padat">LUKA</th><th class="padat">MENGUNGSI</th><th>CATATAN</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($kejadian->riwayat as $riwayat)
                            <tr>
                                <td class="padat">{{ tgl_indo2($riwayat->created_at) }}</td>
                                <td>{{ $riwayat->status_label ?? $riwayat->status }}</td>
                                <td class="padat">{{ $riwayat->jumlah_terdampak }}</td>
                                <td class="padat">{{ $riwayat->korban_meninggal }}</td>
                                <td class="padat">{{ $riwayat->korban_luka }}</td>
                                <td class="padat">{{ $riwayat->korban_mengungsi }}</td>
                                <td>{{ $riwayat->keterangan }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Belum ada riwayat pembaruan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
