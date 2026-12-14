@extends('admin.layouts.index')

@section('title')
    <h1>Sinkronisasi PRODESKEL</h1>
@endsection

@section('breadcrumb')
    <li class="active">{{ $subtitle }}</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="row">
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Setelan Koneksi</h3>
                </div>
                {!! form_open(ci_route('prodeskel.simpan_setting'), ['class' => 'form-horizontal']) !!}
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Kode Registrasi</label>
                        <div class="col-sm-8">
                            <input type="text" name="kode_registrasi" class="form-control"
                                value="{{ $setting->kode_registrasi ?? '' }}" placeholder="Kode registrasi desa">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Kata Sandi</label>
                        <div class="col-sm-8">
                            <input type="password" name="password" class="form-control" autocomplete="new-password"
                                placeholder="{{ ($setting && $setting->password) ? '•••••• (tersimpan — isi untuk mengganti)' : 'Kata sandi PRODESKEL' }}">
                            <p class="help-block">Kosongkan bila tidak ingin mengubah kata sandi tersimpan.</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">URL PRODESKEL</label>
                        <div class="col-sm-8">
                            <input type="text" name="base_url" class="form-control"
                                value="{{ $setting->base_url ?? 'https://prodeskel.binapemdes.kemendagri.go.id' }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Aktif</label>
                        <div class="col-sm-8">
                            <label class="checkbox-inline">
                                <input type="checkbox" name="aktif" value="1" {{ ($setting && $setting->aktif) ? 'checked' : '' }}>
                                Aktifkan sinkronisasi
                            </label>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    <button type="button" id="btn-tes-koneksi" class="btn btn-default">
                        <i class="fa fa-plug"></i> Tes Koneksi
                    </button>
                    <span id="hasil-tes" style="margin-left:8px;"></span>
                </div>
                {!! form_close() !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Aksi Sinkronisasi</h3>
                </div>
                <div class="box-body">
                    <p>Sinkronisasi dua arah antara data kependudukan OpenSID dan Data Dasar Keluarga (DDK) PRODESKEL.</p>
                    <div class="btn-group">
                        <a href="{{ ci_route('prodeskel.tarik') }}" class="btn btn-success disabled">
                            <i class="fa fa-download"></i> Tarik dari PRODESKEL
                        </a>
                        <a href="{{ ci_route('prodeskel.kirim') }}" class="btn btn-warning disabled">
                            <i class="fa fa-upload"></i> Kirim ke PRODESKEL
                        </a>
                    </div>
                    <p class="help-block" style="margin-top:8px;">
                        <i class="fa fa-info-circle"></i> Tarik/Kirim masih dalam penyelesaian (menunggu validasi terhadap PRODESKEL live).
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Riwayat Sinkronisasi</h3>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Arah</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Berhasil</th>
                                <th>Gagal</th>
                                <th>Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td>{{ $log->created_at }}</td>
                                    <td>{{ strtoupper($log->arah) }}</td>
                                    <td>{{ ucfirst($log->status) }}</td>
                                    <td>{{ $log->total }}</td>
                                    <td>{{ $log->berhasil }}</td>
                                    <td>{{ $log->gagal }}</td>
                                    <td>{{ $log->pesan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center">Belum ada riwayat sinkronisasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#btn-tes-koneksi').on('click', function () {
                var $btn = $(this), $hasil = $('#hasil-tes');
                $btn.prop('disabled', true);
                $hasil.html('<i class="fa fa-spinner fa-spin"></i> Menghubungi PRODESKEL...');
                $.getJSON('{{ ci_route('prodeskel.tes_koneksi') }}')
                    .done(function (r) {
                        $hasil.html('<span class="text-' + (r.status ? 'green' : 'red') + '">' +
                            '<i class="fa fa-' + (r.status ? 'check' : 'times') + '"></i> ' + r.pesan + '</span>');
                    })
                    .fail(function () {
                        $hasil.html('<span class="text-red"><i class="fa fa-times"></i> Gagal menghubungi server.</span>');
                    })
                    .always(function () { $btn.prop('disabled', false); });
            });
        });
    </script>
@endpush
