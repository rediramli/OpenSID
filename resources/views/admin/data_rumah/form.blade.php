@extends('admin.layouts.index')

@section('title')
    <h1>Data Rumah<small>{{ $action }} Rumah/Bangunan</small></h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ ci_route('data_rumah') }}">Data Rumah</a></li>
    <li class="active">{{ $action }} Data Rumah</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.layouts.components.tombol_kembali', ['url' => ci_route('data_rumah'), 'label' => 'Daftar Data Rumah'])
        </div>
        {!! form_open($form_action, 'class="form-horizontal" id="validasi" enctype="multipart/form-data"') !!}
        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-3 control-label" for="nomor_rumah">Nomor Rumah</label>
                <div class="col-sm-9">
                    <input class="form-control input-sm" placeholder="Nomor rumah (jika ada penomoran desa)" type="text" name="nomor_rumah" id="nomor_rumah" maxlength="50" value="{{ $utama->nomor_rumah }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="alamat">Alamat / Lokasi</label>
                <div class="col-sm-9">
                    <input class="form-control input-sm" placeholder="Alamat atau patokan lokasi rumah" type="text" name="alamat" id="alamat" maxlength="255" value="{{ $utama->alamat }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="id_wilayah">Wilayah (Dusun/RW/RT)</label>
                <div class="col-sm-9">
                    <select class="form-control input-sm select2" name="id_wilayah" id="id_wilayah">
                        <option value="">-- Pilih Wilayah --</option>
                        @foreach ($list_wilayah as $wilayah)
                            <option value="{{ $wilayah->id }}" @selected($utama->id_wilayah == $wilayah->id)>{{ strtoupper(setting('sebutan_dusun')) . ' ' . $wilayah->dusun . ' RW ' . $wilayah->rw . ' RT ' . $wilayah->rt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="status_hunian">Status Hunian</label>
                <div class="col-sm-9">
                    <select class="form-control input-sm required" name="status_hunian" id="status_hunian">
                        @foreach ($status_hunian as $kode => $label)
                            <option value="{{ $kode }}" @selected(($utama->status_hunian ?? 'berpenghuni') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="id_pemilik">Pemilik (Penduduk Desa)</label>
                <div class="col-sm-9">
                    <select class="form-control input-sm select2" name="id_pemilik" id="id_pemilik">
                        <option value="">-- Pilih Pemilik --</option>
                        @foreach ($list_pemilik as $penduduk)
                            <option value="{{ $penduduk->id }}" @selected($utama->id_pemilik == $penduduk->id)>{{ $penduduk->nik . ' - ' . $penduduk->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="nama_penanggung_jawab">Penanggung Jawab (jika pemilik di luar desa)</label>
                <div class="col-sm-9">
                    <div class="row">
                        <div class="col-sm-6">
                            <input class="form-control input-sm" placeholder="Nama penanggung jawab/pemilik luar desa" type="text" name="nama_penanggung_jawab" id="nama_penanggung_jawab" maxlength="100" value="{{ $utama->nama_penanggung_jawab }}">
                        </div>
                        <div class="col-sm-6">
                            <input class="form-control input-sm number" placeholder="Telepon/WhatsApp" type="text" name="telepon_penanggung_jawab" id="telepon_penanggung_jawab" maxlength="50" value="{{ $utama->telepon_penanggung_jawab }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="id_rtm">Rumah Tangga (jika berpenghuni)</label>
                <div class="col-sm-9">
                    <select class="form-control input-sm select2" name="id_rtm" id="id_rtm">
                        <option value="">-- Pilih Rumah Tangga --</option>
                        @foreach ($list_rtm as $rtm)
                            <option value="{{ $rtm->id }}" @selected($utama->id_rtm == $rtm->id)>No. KK {{ $rtm->no_kk }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Koordinat Peta</label>
                <div class="col-sm-9">
                    <div class="row">
                        <div class="col-sm-4">
                            <input class="form-control input-sm" placeholder="Latitude" type="text" name="lat" id="lat" value="{{ $utama->lat }}">
                        </div>
                        <div class="col-sm-4">
                            <input class="form-control input-sm" placeholder="Longitude" type="text" name="lng" id="lng" value="{{ $utama->lng }}">
                        </div>
                        <div class="col-sm-4">
                            <input class="form-control input-sm number" placeholder="Zoom" type="text" name="zoom" id="zoom" value="{{ $utama->zoom ?? 10 }}">
                        </div>
                    </div>
                    <div id="map-rumah" style="width: 100%; height: 300px; margin-top: 10px;"></div>
                    <small class="help-block">Klik pada peta atau geser penanda untuk menentukan koordinat rumah.</small>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="foto">Foto Rumah</label>
                <div class="col-sm-9">
                    @if (! empty($utama->foto))
                        <img src="{{ base_url(LOKASI_FOTO_RUMAH . 'sedang_' . $utama->foto) }}" class="img-responsive" width="160"><br>
                    @endif
                    <input type="file" name="foto" id="foto" accept="image/*">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" for="keterangan">Keterangan</label>
                <div class="col-sm-9">
                    <textarea class="form-control input-sm" name="keterangan" id="keterangan" rows="3" placeholder="Keterangan kondisi rumah (mis. tidak layak huni, warisan belum ditempati)">{{ $utama->keterangan }}</textarea>
                </div>
            </div>
        </div>
        <div class="box-footer">
            <button type="reset" class="btn btn-social btn-danger btn-sm pull-left"><i class="fa fa-times"></i> Batal</button>
            <button type="submit" class="btn btn-social btn-info btn-sm pull-right"><i class="fa fa-check"></i> Simpan</button>
        </div>
        {!! form_close() !!}
    </div>
@endsection

@include('admin.layouts.components.asset_peta')

@push('scripts')
    <script>
        (function() {
            if (typeof L === 'undefined' || !document.getElementById('map-rumah')) {
                return;
            }
            var latEl = document.getElementById('lat');
            var lngEl = document.getElementById('lng');
            var zoomEl = document.getElementById('zoom');
            var posisi = [{{ $utama->lat ?: ($desa->lat ?? -6.2) }}, {{ $utama->lng ?: ($desa->lng ?? 106.8) }}];
            var zoom = parseInt(zoomEl.value || {{ $utama->zoom ?: 10 }}, 10);
            var map = L.map('map-rumah', pengaturan_peta).setView(posisi, zoom);
            var baseLayers = getBaseLayers(map, MAPBOX_KEY, JENIS_PETA);
            L.control.layers(baseLayers, null, { position: 'topleft', collapsed: true }).addTo(map);
            var marker = L.marker(posisi, {
                draggable: true
            }).addTo(map);
            function setPoint(latlng) {
                marker.setLatLng(latlng);
                latEl.value = latlng.lat.toFixed(7);
                lngEl.value = latlng.lng.toFixed(7);
            }
            map.on('click', function(e) {
                setPoint(e.latlng);
            });
            marker.on('dragend', function(e) {
                setPoint(e.target.getLatLng());
            });
            map.on('zoomend', function() {
                zoomEl.value = map.getZoom();
            });
        })();
    </script>
@endpush
