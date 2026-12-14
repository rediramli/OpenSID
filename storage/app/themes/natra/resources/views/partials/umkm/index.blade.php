@extends('theme::layouts.full-content')
@include('theme::commons.asset_peta')

@section('content')
    <div class="single_category wow fadeInDown">
        <h2> <span class="bold_line"><span></span></span> <span class="solid_line"></span> <span class="title_text">Direktori UMKM</span></h2>
    </div>

    <div class="box box-primary">
        <div class="box-body">
            <form method="get" action="<?= site_url('umkm') ?>" class="form-inline text-center">
                <div class="row">
                    <div class="col-sm-12">
                        <select name="bidang_usaha" class="form-control select2" id="id_bidang">
                            <option selected value="">Semua Bidang Usaha</option>
                            @foreach ($bidang_usaha ?? [] as $kode => $label)
                                <option value="{{ $kode }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="search" maxlength="50" class="form-control" placeholder="Cari UMKM (nama, alamat, deskripsi)">
                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                    </div>
                </div>
            </form>
        </div>
        <br />

        <div class="row" id="umkm-list">
            @if (empty($umkm))
                <div class="col-sm-12">Tidak ada UMKM yang tersedia</div>
            @endif
            @foreach ($umkm as $u)
                <div class="col-sm-4">
                    <div class="box box-info">
                        <div class="box-body">
                            <b>{{ $u['nama'] }}</b>
                            <p class="text-sm">Pemilik: {{ $u['pemilik'] }} &middot; {{ $u['bidang'] }}</p>
                            <p class="text-sm"><i class="fa fa-map-marker"></i> {{ $u['alamat'] }}</p>
                            @if ($u['jam'] !== '-')
                                <p class="text-sm"><i class="fa fa-clock-o"></i> {{ $u['jam'] }}</p>
                            @endif
                            <p class="text-sm">{{ $u['deskripsi'] }}</p>
                            @if ($u['jumlah_produk'] > 0)
                                <p class="text-sm"><b>{{ $u['jumlah_produk'] }} produk terdaftar</b></p>
                            @endif
                        </div>
                        <div class="box-footer">
                            @if (! empty($u['pesan_wa']))
                                <a href="{{ $u['pesan_wa'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">Hubungi</a>
                            @endif
                            <a href="<?= site_url('lapak') ?>" class="btn btn-social btn-info btn-sm">Lihat Lapak</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div id="map" style="width: 100%; height: 400px;"></div>
@endsection

@push('scripts')
    <script>
        const UMK_LOKASI = @json($lokasi ?? []);
        (function () {
            if (typeof L === 'undefined' || !document.getElementById('map') || UMK_LOKASI.length === 0) {
                return;
            }
            const posisi = [UMK_LOKASI[0].lat, UMK_LOKASI[0].lng];
            const map = L.map('map').setView(posisi, 13);
            UMK_LOKASI.forEach(function (item) {
                L.marker([item.lat, item.lng]).addTo(map).bindPopup(item.nama);
            });
        })();
    </script>
@endpush
