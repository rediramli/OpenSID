@extends('admin.layouts.index')
@include('admin.layouts.components.asset_validasi')

@section('title')
    <h1>
        Data Kejadian Bencana
        <small>{{ $action }} Data</small>
    </h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ ci_route('kejadian_bencana') }}">Data Kejadian Bencana</a></li>
    <li class="active">{{ $action }} Data</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.layouts.components.tombol_kembali', ['url' => ci_route('kejadian_bencana'), 'label' => 'Data Kejadian Bencana'])
        </div>

        {!! form_open($form_action, 'id="validasi" enctype="multipart/form-data"') !!}
        <div class="box-body">
            <div class="form-group">
                <label>Judul Kejadian</label>
                <input type="text" name="judul" class="form-control input-sm required" placeholder="Judul Kejadian" value="{{ $kejadian->judul }}">
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Jenis Bencana</label>
                        <select class="form-control select2 required" name="jenis_bencana">
                            <option value="">Pilih Jenis Bencana</option>
                            @foreach ($jenis_bencana as $key => $label)
                                <option value="{{ $key }}" @selected($key == $kejadian->jenis_bencana)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Waktu Kejadian</label>
                        <input type="datetime-local" name="waktu_kejadian" class="form-control input-sm required" value="{{ $kejadian->waktu_kejadian?->format('Y-m-d\TH:i') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Waktu Selesai (opsional)</label>
                        <input type="datetime-local" name="waktu_selesai" class="form-control input-sm" value="{{ $kejadian->waktu_selesai?->format('Y-m-d\TH:i') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>{{ setting('sebutan_dusun') }}</label>
                        <input type="text" name="dusun" class="form-control input-sm" placeholder="{{ setting('sebutan_dusun') }}" value="{{ $kejadian->dusun }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>RW</label>
                        <input type="text" name="rw" class="form-control input-sm" placeholder="RW" value="{{ $kejadian->rw }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>RT</label>
                        <input type="text" name="rt" class="form-control input-sm" placeholder="RT" value="{{ $kejadian->rt }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Latitude</label>
                        <input type="text" name="latitude" class="form-control input-sm" placeholder="-7.0000000" value="{{ $kejadian->latitude }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Longitude</label>
                        <input type="text" name="longitude" class="form-control input-sm" placeholder="110.0000000" value="{{ $kejadian->longitude }}">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat / Keterangan Lokasi</label>
                <textarea name="alamat" class="form-control input-sm" rows="2" placeholder="Alamat atau keterangan lokasi">{{ $kejadian->alamat }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control select2 required" name="status">
                            @foreach ($status_kejadian as $key => $label)
                                <option value="{{ $key }}" @selected($key == ($kejadian->status ?? \Modules\KejadianBencana\Enums\StatusKejadianEnum::BERLANGSUNG))>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Foto Kondisi Lapangan</label>
                        <input type="file" name="foto" class="form-control input-sm" accept="image/*">
                        @if ($kejadian->url_foto)
                            <p class="help-block"><img src="{{ $kejadian->url_foto }}" class="penduduk_kecil" alt="Foto kejadian"></p>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Sumber Data Pemantauan (opsional)</label>
                        <input type="text" name="sumber_data" class="form-control input-sm" placeholder="Mis. Pos Pantau Sungai ..." value="{{ $kejadian->sumber_data }}">
                        <p class="help-block">Rujukan ke data pemantauan yang sudah ada, mis. tinggi muka air.</p>
                    </div>
                </div>
            </div>

            <fieldset>
                <legend>Dampak</legend>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Jumlah Terdampak</label>
                            <input type="number" min="0" name="jumlah_terdampak" class="form-control input-sm" value="{{ $kejadian->jumlah_terdampak ?? 0 }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Meninggal</label>
                            <input type="number" min="0" name="korban_meninggal" class="form-control input-sm" value="{{ $kejadian->korban_meninggal ?? 0 }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Luka-luka</label>
                            <input type="number" min="0" name="korban_luka" class="form-control input-sm" value="{{ $kejadian->korban_luka ?? 0 }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Mengungsi</label>
                            <input type="number" min="0" name="korban_mengungsi" class="form-control input-sm" value="{{ $kejadian->korban_mengungsi ?? 0 }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Rumah Rusak</label>
                            <input type="number" min="0" name="rumah_rusak" class="form-control input-sm" value="{{ $kejadian->rumah_rusak ?? 0 }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Fasilitas Rusak</label>
                            <input type="number" min="0" name="fasilitas_rusak" class="form-control input-sm" value="{{ $kejadian->fasilitas_rusak ?? 0 }}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Akses Jalan Terputus?</label>
                    <select class="form-control select2" name="jalan_terputus">
                        @foreach ($status_enum as $key => $label)
                            <option value="{{ $key }}" @selected($key == ($kejadian->jalan_terputus ? 1 : 0))>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </fieldset>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control input-sm" rows="5" placeholder="Keterangan kejadian">{{ $kejadian->keterangan }}</textarea>
            </div>

            @if ($kejadian->exists)
                <div class="form-group">
                    <label>Catatan Pembaruan (tersimpan sebagai riwayat)</label>
                    <textarea name="catatan_pembaruan" class="form-control input-sm" rows="3" placeholder="Catatan pembaruan kondisi terkini">{{ $catatan }}</textarea>
                </div>
            @endif
        </div>
        <div class="box-footer">
            <button type="reset" class="btn btn-social btn-danger btn-sm"><i class="fa fa-times"></i> Batal</button>
            <button type="submit" class="btn btn-social btn-info btn-sm pull-right"><i class="fa fa-check"></i> Simpan</button>
        </div>
        </form>
    </div>
@endsection
