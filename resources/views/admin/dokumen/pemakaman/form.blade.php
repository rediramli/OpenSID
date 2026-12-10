@extends('admin.layouts.index')
@include('admin.layouts.components.asset_validasi')
@include('admin.layouts.components.datetime_picker')
@section('title')
    <h1>Form Buku Pokok Pemakaman</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ site_url('pemakaman') }}"> Buku Pokok Pemakaman</a></li>
    <li class="active">Form Pemakaman</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="box box-info">
        {!! form_open($form_action, 'class="form-horizontal" id="validasi"') !!}
        <div class="box-header with-border">
            <x-kembali-button judul="Kembali Daftar Buku Pokok Pemakaman" url="pemakaman"/>
        </div>
        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-3 control-label" for="id_pend">Almarhum/Almarhumah</label>
                <div class="col-sm-8">
                    <select id="id_pend" name="id_pend" class="form-control input-sm select2">
                        <option value="">-- Pilih Penduduk Meninggal --</option>
                        @foreach ($list_almarhum as $almarhum)
                            <option value="{{ $almarhum->id }}" @selected($pemakaman->id_pend == $almarhum->id)>
                                {{ $almarhum->nik }} - {{ $almarhum->nama }}
                            </option>
                        @endforeach
                    </select>
                    <span class="help-block">Daftar penduduk dengan status dasar "Mati". Kosongkan jika data tidak terdaftar sebagai penduduk desa.</span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="tgl_pemakaman">Tanggal Pemakaman</label>
                <div class="col-sm-8">
                    <input id="tgl_pemakaman" name="tgl_pemakaman" class="form-control input-sm tanggal" type="text"
                        placeholder="dd-mm-yyyy" autocomplete="off"
                        value="{{ $pemakaman->tgl_pemakaman ? tgl_indo($pemakaman->tgl_pemakaman) : '' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="tempat_pemakaman">Tempat Pemakaman (TPU)</label>
                <div class="col-sm-8">
                    <input id="tempat_pemakaman" name="tempat_pemakaman" class="form-control input-sm" type="text"
                        maxlength="100" placeholder="Contoh: TPU Desa"
                        value="{{ $pemakaman->tempat_pemakaman }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="alamat_pemakaman">Alamat Pemakaman</label>
                <div class="col-sm-8">
                    <input id="alamat_pemakaman" name="alamat_pemakaman" class="form-control input-sm" type="text"
                        maxlength="200" placeholder="Alamat lokasi pemakaman"
                        value="{{ $pemakaman->alamat_pemakaman }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="nama_pelapor">Nama Pelapor</label>
                <div class="col-sm-8">
                    <input id="nama_pelapor" name="nama_pelapor" class="form-control input-sm" type="text"
                        maxlength="100" placeholder="Nama pelapor kematian"
                        value="{{ $pemakaman->nama_pelapor }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="nik_pelapor">NIK Pelapor</label>
                <div class="col-sm-8">
                    <input id="nik_pelapor" name="nik_pelapor" class="form-control input-sm number" type="text"
                        maxlength="16" placeholder="NIK pelapor"
                        value="{{ $pemakaman->nik_pelapor }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="kontak_keluarga">Nama & No. HP Keluarga</label>
                <div class="col-sm-8">
                    <input id="kontak_keluarga" name="kontak_keluarga" class="form-control input-sm" type="text"
                        maxlength="100" placeholder="Nama dan nomor HP keluarga"
                        value="{{ $pemakaman->kontak_keluarga }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="keterangan">Keterangan</label>
                <div class="col-sm-8">
                    <textarea id="keterangan" name="keterangan" class="form-control input-sm" rows="2"
                        placeholder="Keterangan tambahan">{{ $pemakaman->keterangan }}</textarea>
                </div>
            </div>
        </div>
        <div class="box-footer">
            <button type="submit" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Simpan</button>
            <a href="{{ site_url('pemakaman') }}" class="btn btn-sm btn-default"><i class="fa fa-times"></i> Batal</a>
        </div>
        {!! form_close() !!}
    </div>
@endsection
