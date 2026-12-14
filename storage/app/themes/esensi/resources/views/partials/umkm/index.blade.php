@extends('theme::layouts.full-content')
@include('theme::commons.asset_peta')

@section('content')
    <nav role="navigation" aria-label="navigation" class="breadcrumb">
        <ol>
            <li><a href="<?= site_url() ?>">Beranda</a></li>
            <li><a href="<?= site_url('lapak') ?>">Lapak</a></li>
            <li aria-current="page">Direktori UMKM</li>
        </ol>
    </nav>
    <h1 class="text-h2"><i class="fas fa-shopping-bag mr-1"></i> Direktori UMKM</h1>
    <p class="text-sm text-gray-500 mb-4">Profil usaha warga (pelapak) dan kategori usaha sesuai issue #12310.</p>

    <form method="get" action="<?= site_url('umkm') ?>" class="w-full block py-4">
        <div class="flex gap-3 lg:w-7/12 flex-col lg:flex-row">
            <select class="form-input inline-block select2" id="id_bidang" name="bidang_usaha" style="min-width: 25%">
                <option selected value="">Semua Bidang Usaha</option>
                @foreach ($bidang_usaha ?? [] as $kode => $label)
                    <option value="{{ $kode }}">{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" id="search" name="search" maxlength="50" class="form-input" placeholder="Cari UMKM (nama, alamat, deskripsi)" />
            <button class="btn btn-primary flex-shrink-0 text-center" type="submit">Tampilkan</button>
        </div>
    </form>

    @if (! empty($umkm))
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 py-1" id="umkm-list">
            @foreach ($umkm as $u)
                <div class="bg-white rounded-lg shadow p-4 flex flex-col justify-between space-y-4">
                    <div class="space-y-1/2 text-sm flex flex-col">
                        <span class="font-heading font-medium">{{ $u['nama'] }}</span>
                        <span class="text-xs text-gray-500">Pemilik: {{ $u['pemilik'] }} &middot; {{ $u['bidang'] }}</span>
                        <span class="text-xs"><i class="fas fa-map-marker-alt"></i> {{ $u['alamat'] }}</span>
                        @if ($u['jam'] !== '-')
                            <span class="text-xs"><i class="fas fa-clock"></i> {{ $u['jam'] }}</span>
                        @endif
                        <p class="text-xs">{{ Str::limit($u['deskripsi'], 120) }}</p>
                        @if ($u['jumlah_produk'] > 0)
                            <span class="text-xs font-bold text-gray-500">{{ $u['jumlah_produk'] }} produk terdaftar</span>
                        @endif
                    </div>
                    <div class="group flex items-center space-x-1">
                        @if (! empty($u['pesan_wa']))
                            <a href="{{ $u['pesan_wa'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary text-xs text-center">
                                <i class="fa fa-whatsapp"></i> Hubungi
                            </a>
                        @endif
                        <a href="<?= site_url('lapak') ?>" class="btn btn-secondary text-xs text-center rounded-0">
                            <i class="fas fa-store"></i> Lihat Lapak
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="py-2">Tidak ada UMKM yang tersedia</p>
    @endif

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
