@if (($tindakan_aktif ?? collect())->isNotEmpty())
    <div class="box box-warning">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-bell-o"></i> Tindakan Hari Ini</h3>
            <div class="box-tools pull-right">
                <a href="{{ ci_route('tindakan') }}" class="btn btn-xs btn-warning">Lihat Semua</a>
            </div>
        </div>
        <div class="box-body">
            <ul class="list-unstyled mb-0">
                @foreach ($tindakan_aktif as $item)
                    <li style="padding: 4px 0;">
                        @if ($item->prioritas === 'tinggi')
                            <span class="label label-danger">Tinggi</span>
                        @elseif ($item->prioritas === 'sedang')
                            <span class="label label-warning">Sedang</span>
                        @else
                            <span class="label label-default">Rendah</span>
                        @endif
                        <strong>{{ $item->judul }}</strong>
                        <span class="text-muted">— PIC: {{ $item->pic->nama ?? 'Belum ditentukan' }}</span>
                        @if ($item->url)
                            <a href="{{ site_url($item->url) }}" class="btn btn-xs btn-primary pull-right">Kerjakan</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
