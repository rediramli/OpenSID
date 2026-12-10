<form id="validasi" action="{{ $form_action }}" method="post" target="_blank">
    <div class="modal-body">
        <p>Cetak/unduh <strong>{{ $jenis == 'pelaporan' ? 'Pelaporan Kematian Desa/Kelurahan (Lampiran II)' : 'Buku Pokok Pemakaman (Lampiran I)' }}</strong>.</p>
        @if (! empty($pamong))
            <div class="form-group">
                <label class="control-label">Pamong Tertanda</label>
                <select class="form-control input-sm select2 required" name="pamong_ttd">
                    <option value="">Pilih Staf Penandatangan</option>
                    @foreach ($pamong as $data)
                        <option value="{{ $data['pamong_id'] }}" @selected($pamong_ttd?->pamong_id == $data['pamong_id'])>
                            {{ $data['pamong_nama'] }} ({{ $data['pamong_jabatan'] }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="control-label">Pamong Mengetahui</label>
                <select class="form-control input-sm select2 required" name="pamong_ketahui">
                    <option value="">Pilih Staf Mengetahui</option>
                    @foreach ($pamong as $data)
                        <option value="{{ $data['pamong_id'] }}" @selected($pamong_ketahui?->pamong_id == $data['pamong_id'])>
                            {{ $data['pamong_nama'] }} ({{ $data['pamong_jabatan'] }})
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>
    <div class="modal-footer">
        {!! batal() !!}
        <button type="submit" class="btn btn-social btn-info btn-sm" id="btn-ok">
            @if ($aksi == 'cetak')
                <i class='fa fa-print'></i> Cetak
            @else
                <i class='fa fa-download'></i> Unduh
            @endif
        </button>
    </div>
</form>
@include('admin.layouts.components.validasi_form')
<script type="text/javascript">
    $('document').ready(function() {
        $('#validasi').submit(function() {
            if ($('#validasi').valid()) {
                $('#modalBox').modal('hide');
            }
        });
    });
</script>
