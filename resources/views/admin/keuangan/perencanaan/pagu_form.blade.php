<form id="validasi" action="{{ $form_action }}" method="POST">
    <input type="hidden" name="id" value="{{ $main->id ?? '' }}" />
    <div class="modal-body">
        <div class="form-group">
            <label class="control-label" for="tahun">Tahun Anggaran</label>
            <input id="tahun" name="tahun" type="number" class="form-control input-sm required" min="2000" max="2100"
                value="{{ $main->tahun ?? $tahun }}" />
        </div>
        <div class="form-group">
            <label class="control-label" for="sumber_dana">Sumber Dana</label>
            <select id="sumber_dana" name="sumber_dana" class="form-control input-sm required">
                <option value="">-- Pilih Sumber Dana --</option>
                @foreach ($sumber_dana as $kode => $label)
                    <option value="{{ $kode }}" @selected(($main->sumber_dana ?? '') === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="control-label" for="pagu">Pagu Indikatif (Rp)</label>
            <input id="pagu" name="pagu" type="number" class="form-control input-sm required" min="0"
                value="{{ $main->pagu ?? 0 }}" />
        </div>
        <div class="form-group">
            <label class="control-label" for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" class="form-control input-sm" rows="2" maxlength="255">{{ $main->keterangan ?? '' }}</textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="reset" class="btn btn-social btn-danger btn-sm pull-left"><i class="fa fa-times"></i> Batal</button>
        <button type="submit" class="btn btn-social btn-info btn-sm"><i class="fa fa-check"></i> Simpan</button>
    </div>
</form>
