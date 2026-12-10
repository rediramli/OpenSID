<table>
    <tbody>
        <tr>
            <td>
                @if ($aksi != 'unduh')
                    <img class="logo" src="{{ gambar_desa($desa['logo']) }}" alt="logo-desa">
                @endif
                <h1 class="judul">
                    PEMERINTAH {!! strtoupper(setting('sebutan_kabupaten') . ' ' . $desa['nama_kabupaten'] . ' <br>' . setting('sebutan_kecamatan') . ' ' . $desa['nama_kecamatan'] . ' <br>' . setting('sebutan_desa') . ' ' . $desa['nama_desa']) !!}
                </h1>
            </td>
        </tr>
        <tr>
            <td><hr class="garis"></td>
        </tr>
        <tr>
            <td class="text-center">
                <h2>BUKU POKOK PEMAKAMAN</h2>
            </td>
        </tr>
        <tr>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>
                <table class="border thick">
                    <thead>
                        <tr class="border thick">
                            <th>NO</th>
                            <th>NIK</th>
                            <th>NAMA</th>
                            <th>TEMPAT & TANGGAL MENINGGAL</th>
                            <th>TANGGAL PEMAKAMAN</th>
                            <th>TEMPAT PEMAKAMAN</th>
                            <th>NAMA PELAPOR</th>
                            <th>NIK PELAPOR</th>
                            <th>NAMA & NO. HP KELUARGA</th>
                            <th>KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($main as $key => $data)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td>{{ $data->nik }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>{{ trim(($data->meninggal_di ?? '') . ($data->tgl_meninggal ? ', ' . tgl_indo($data->tgl_meninggal) : ''), ', ') }}</td>
                                <td>{{ $data->tgl_pemakaman ? tgl_indo($data->tgl_pemakaman) : '' }}</td>
                                <td>{{ trim(($data->tempat_pemakaman ?? '') . ($data->alamat_pemakaman ? ' - ' . $data->alamat_pemakaman : '')) }}</td>
                                <td>{{ $data->nama_pelapor }}</td>
                                <td>{{ $data->nik_pelapor }}</td>
                                <td>{{ $data->kontak_keluarga }}</td>
                                <td>{{ $data->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="10">Belum ada data pemakaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>
