@include('admin.layouts.components.validasi_form')

<form id="validasi" action="{{ $form_action }}" method="POST">
    <div class="modal-body">
        <div class="form-group">
            <label class="control-label" for="nama_usaha">Nama Usaha / UMKM</label>
            <input class="form-control input-sm strip_tags" type="text" name="nama_usaha" id="nama_usaha" maxlength="100" placeholder="Contoh: Keripik Singkong Bu Sari" value="{{ $main->nama_usaha ?? '' }}" />
        </div>
        <div class="form-group">
            <label class="control-label" for="id_pend">Pemilik Usaha (Penduduk)</label>
            <select class="form-control input-sm select2 required" id="id_pend" name="id_pend" onchange="tampil_telepon($(this).find(':selected'))">
                <option value="">-- Silakan Cari NIK - Nama Penduduk --</option>
                @foreach ($list_penduduk as $penduduk)
                    <option value="{{ $penduduk->id }}" @selected(($main->id_pend ?? null) == $penduduk->id) data-telepon="{{ $penduduk->telepon }}">{{ $penduduk->nik . ' - ' . $penduduk->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label" for="bidang_usaha">Bidang / Kategori Usaha</label>
                    <select class="form-control input-sm select2" id="bidang_usaha" name="bidang_usaha">
                        <option value="">-- Pilih Bidang Usaha --</option>
                        @foreach ($bidang_usaha ?? [] as $kode => $label)
                            <option value="{{ $kode }}" @selected(($main->bidang_usaha ?? '') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label" for="telepon">No. Telepon / WhatsApp</label>
                    <input class="form-control input-sm number required" type="text" name="telepon" id="telepon" placeholder="Nomor Telepon / WhatsApp" value="{{ $main->telepon ?? '' }}" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-7">
                <div class="form-group">
                    <label class="control-label" for="alamat">Alamat / Lokasi Usaha</label>
                    <input class="form-control input-sm strip_tags" type="text" name="alamat" id="alamat" maxlength="200" placeholder="Alamat atau patokan lokasi usaha" value="{{ $main->alamat ?? '' }}" />
                </div>
            </div>
            <div class="col-sm-5">
                <div class="form-group">
                    <label class="control-label" for="jam_operasional">Jam Operasional</label>
                    <input class="form-control input-sm strip_tags" type="text" name="jam_operasional" id="jam_operasional" maxlength="100" placeholder="Contoh: 08.00 - 17.00 WIB" value="{{ $main->jam_operasional ?? '' }}" />
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label" for="deskripsi">Deskripsi Singkat Usaha</label>
            <textarea class="form-control input-sm strip_tags" name="deskripsi" id="deskripsi" rows="3" placeholder="Deskripsi singkat profil UMKM dan produk unggulan">{{ $main->deskripsi ?? '' }}</textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="reset" class="btn btn-social btn-danger btn-sm pull-left"><i class="fa fa-times"></i> Batal</button>
        <button type="submit" class="btn btn-social btn-info btn-sm"><i class="fa fa-check"></i> Simpan</button>
    </div>
</form>

<script type="text/javascript">
    function tampil_telepon(elem) {
        var telepon = elem.data('telepon');
        $('#telepon').val(telepon);
    }
</script>
