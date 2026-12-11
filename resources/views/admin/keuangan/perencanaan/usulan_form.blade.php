<form id="validasi" action="{{ $form_action }}" method="POST">
    <input type="hidden" name="id" value="{{ $main->id ?? '' }}" />
    <div class="modal-body">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    <label class="control-label" for="tahun">Tahun Anggaran</label>
                    <input id="tahun" name="tahun" type="number" class="form-control input-sm required" min="2000" max="2100"
                        value="{{ $main->tahun ?? $tahun }}" />
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label class="control-label" for="bidang">Bidang</label>
                    <select id="bidang" name="bidang" class="form-control input-sm required">
                        <option value="">-- Pilih Bidang --</option>
                        @foreach ($bidang as $kode => $label)
                            <option value="{{ $kode }}" @selected(($main->bidang ?? '') == $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label class="control-label" for="status">Status Usulan</label>
                    <select id="status" name="status" class="form-control input-sm required">
                        @foreach ($status as $kode => $label)
                            <option value="{{ $kode }}" @selected(($main->status ?? 0) == $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label" for="nama_kegiatan">Nama Kegiatan</label>
            <input id="nama_kegiatan" name="nama_kegiatan" type="text" class="form-control input-sm required" maxlength="200"
                value="{{ $main->nama_kegiatan ?? '' }}" placeholder="Contoh: Pembangunan jalan RT 05" />
        </div>
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label" for="asal_usulan">Asal Usulan</label>
                    <input id="asal_usulan" name="asal_usulan" type="text" class="form-control input-sm" maxlength="100"
                        value="{{ $main->asal_usulan ?? '' }}" placeholder="Dusun / Musrenbangdes" />
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label" for="lokasi">Lokasi</label>
                    <input id="lokasi" name="lokasi" type="text" class="form-control input-sm" maxlength="200"
                        value="{{ $main->lokasi ?? '' }}" placeholder="Lokasi kegiatan" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="control-label" for="volume">Volume</label>
                    <input id="volume" name="volume" type="number" step="0.01" min="0" class="form-control input-sm"
                        value="{{ $main->volume ?? '' }}" />
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="control-label" for="satuan">Satuan</label>
                    <input id="satuan" name="satuan" type="text" class="form-control input-sm" maxlength="30"
                        value="{{ $main->satuan ?? '' }}" placeholder="m, unit, paket" />
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="control-label" for="prioritas">Prioritas</label>
                    <input id="prioritas" name="prioritas" type="number" min="0" class="form-control input-sm"
                        value="{{ $main->prioritas ?? 1 }}" />
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="control-label" for="sumber_dana">Sumber Dana</label>
                    <select id="sumber_dana" name="sumber_dana" class="form-control input-sm required">
                        <option value="">-- Pilih Sumber Dana --</option>
                        @foreach ($sumber_dana as $kode => $label)
                            <option value="{{ $kode }}" @selected(($main->sumber_dana ?? '') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label" for="perkiraan_biaya">Perkiraan Biaya (Rp)</label>
            <input id="perkiraan_biaya" name="perkiraan_biaya" type="number" min="0" class="form-control input-sm required"
                value="{{ $main->perkiraan_biaya ?? 0 }}" />
        </div>
        <div class="form-group">
            <label class="control-label" for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" class="form-control input-sm" rows="2">{{ $main->keterangan ?? '' }}</textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="reset" class="btn btn-social btn-danger btn-sm pull-left"><i class="fa fa-times"></i> Batal</button>
        <button type="submit" class="btn btn-social btn-info btn-sm"><i class="fa fa-check"></i> Simpan</button>
    </div>
</form>
