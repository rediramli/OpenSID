<style>
    #data-perkembangan .angka { text-align: right; }
    #data-perkembangan tfoot th { background: #f0f0f0; }
</style>

<div id="data-perkembangan">
    <h3 class="box-title">Data Perkembangan Penduduk {{ getBulan($bulan_mulai) }} {{ $tahun_mulai }} s.d. {{ getBulan($bulan_selesai) }} {{ $tahun_selesai }}</h3>

    <form method="get" class="form-inline">
        <div class="form-group">
            <label for="bulan_mulai">Mulai</label>
            <select class="form-control input-sm" name="bulan_mulai" id="bulan_mulai">
                @foreach (bulan() as $no_bulan => $nama_bulan)
                    <option value="{{ $no_bulan }}" @selected($bulan_mulai == $no_bulan)>{{ $nama_bulan }}</option>
                @endforeach
            </select>
            <select class="form-control input-sm" name="tahun_mulai">
                @for ($t = date('Y'); $t >= date('Y') - 10; $t--)
                    <option value="{{ $t }}" @selected($tahun_mulai == $t)>{{ $t }}</option>
                @endfor
            </select>
        </div>
        <div class="form-group">
            <label for="bulan_selesai">Selesai</label>
            <select class="form-control input-sm" name="bulan_selesai" id="bulan_selesai">
                @foreach (bulan() as $no_bulan => $nama_bulan)
                    <option value="{{ $no_bulan }}" @selected($bulan_selesai == $no_bulan)>{{ $nama_bulan }}</option>
                @endforeach
            </select>
            <select class="form-control input-sm" name="tahun_selesai">
                @for ($t = date('Y'); $t >= date('Y') - 10; $t--)
                    <option value="{{ $t }}" @selected($tahun_selesai == $t)>{{ $t }}</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="btn btn-sm btn-info">Tampilkan</button>
    </form>

    <div class="table-responsive" style="margin-top: 15px;">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th class="angka">Awal</th>
                    <th class="angka">Lahir</th>
                    <th class="angka">Datang</th>
                    <th class="angka">Meninggal</th>
                    <th class="angka">Pindah</th>
                    <th class="angka">Hilang</th>
                    <th class="angka">Akhir</th>
                    <th class="angka">Perubahan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($baris as $item)
                    <tr>
                        <td>{{ $item['periode'] }}</td>
                        <td class="angka">{{ number_format($item['awal'], 0, ',', '.') }}</td>
                        <td class="angka">{{ number_format($item['lahir'], 0, ',', '.') }}</td>
                        <td class="angka">{{ number_format($item['datang'], 0, ',', '.') }}</td>
                        <td class="angka">{{ number_format($item['meninggal'], 0, ',', '.') }}</td>
                        <td class="angka">{{ number_format($item['pindah'], 0, ',', '.') }}</td>
                        <td class="angka">{{ number_format($item['hilang'], 0, ',', '.') }}</td>
                        <td class="angka">{{ number_format($item['akhir'], 0, ',', '.') }}</td>
                        <td class="angka">{{ number_format($item['perubahan'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data pada periode pilihan</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th class="text-center">JUMLAH</th>
                    <th class="angka">{{ number_format($total['awal'], 0, ',', '.') }}</th>
                    <th class="angka">{{ number_format($total['lahir'], 0, ',', '.') }}</th>
                    <th class="angka">{{ number_format($total['datang'], 0, ',', '.') }}</th>
                    <th class="angka">{{ number_format($total['meninggal'], 0, ',', '.') }}</th>
                    <th class="angka">{{ number_format($total['pindah'], 0, ',', '.') }}</th>
                    <th class="angka">{{ number_format($total['hilang'], 0, ',', '.') }}</th>
                    <th class="angka">{{ number_format($total['akhir'], 0, ',', '.') }}</th>
                    <th class="angka">{{ number_format($total['perubahan'], 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
    <p class="text-muted">Jumlah kolom Awal adalah penduduk awal bulan pertama pada periode pilihan, dan Jumlah kolom Akhir adalah penduduk akhir bulan terakhir. Keduanya tidak dijumlahkan per baris supaya tidak berlipat.</p>
</div>
