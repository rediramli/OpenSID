@extends('admin.layouts.index')

@include('admin.layouts.components.asset_highcharts')

@push('css')
    <style>
        .rc-toolbar {
            margin-bottom: 15px;
        }
        .rc-kpi-grid {
            display: flex;
            flex-wrap: wrap;
            margin-left: -8px;
            margin-right: -8px;
        }
        .rc-kpi-col {
            width: 25%;
            padding-left: 8px;
            padding-right: 8px;
            margin-bottom: 14px;
        }
        @media (max-width: 991px) {
            .rc-kpi-col {
                width: 50%;
            }
        }
        @media (max-width: 575px) {
            .rc-kpi-col {
                width: 100%;
            }
        }
        .rc-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px 16px;
            height: 100%;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            position: relative;
        }
        .rc-kpi-card.is-primary {
            border-top: 3px solid #2563eb;
        }
        .rc-kpi-card.is-warning {
            border-top: 3px solid #d97706;
        }
        .rc-kpi-card.is-success {
            border-top: 3px solid #059669;
        }
        .rc-kpi-card.is-secondary {
            background: #f8fafc;
            border-top: 2px solid #94a3b8;
            padding: 12px 14px;
        }
        .rc-kpi-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 6px;
        }
        .rc-kpi-value {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.15;
            margin-bottom: 4px;
        }
        .rc-kpi-card.is-secondary .rc-kpi-value {
            font-size: 20px;
        }
        .rc-kpi-meta {
            font-size: 12px;
            color: #475569;
        }
        .rc-kpi-meta.naik {
            color: #059669;
        }
        .rc-kpi-meta.turun {
            color: #dc2626;
        }
        .rc-kpi-meta.peringatan {
            color: #b45309;
            font-weight: 600;
        }
        .rc-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            margin-bottom: 18px;
        }
        .rc-panel-header {
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .rc-panel-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #334155;
            margin: 0;
        }
        .rc-panel-body {
            padding: 16px;
        }
        .rc-summary-box {
            width: 100%;
            min-height: 160px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 12px;
            font-size: 14px;
            line-height: 1.6;
            color: #1e293b;
            background: #f8fafc;
            resize: vertical;
        }
        .rc-summary-list {
            margin: 12px 0 0;
            padding-left: 18px;
            color: #475569;
            font-size: 13px;
        }
        .rc-summary-list li {
            margin-bottom: 4px;
        }
        .rc-topic-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 12px;
        }
        .rc-pill {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .rc-pill:hover {
            background: #f1f5f9;
        }
        .rc-pill.active {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }
        .rc-dataset-list {
            max-height: 460px;
            overflow-y: auto;
        }
        .rc-dataset-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .rc-dataset-row:last-child {
            border-bottom: none;
        }
        .rc-dataset-row:hover {
            background: #f8fafc;
        }
        .rc-dataset-title {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .rc-dataset-desc {
            font-size: 12px;
            color: #64748b;
        }
        .rc-dataset-actions {
            white-space: nowrap;
            display: flex;
            gap: 6px;
        }
        .rc-code-snippet {
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 12px;
            font-family: Menlo, Monaco, Consolas, monospace;
            overflow-x: auto;
        }
        .rc-chart-box {
            min-height: 300px;
            width: 100%;
            margin-bottom: 16px;
        }
        @media print {
            .main-sidebar,
            .main-header,
            .main-footer,
            .content-header,
            .rc-no-print,
            .modal {
                display: none !important;
            }
            .content-wrapper {
                margin-left: 0 !important;
                background: #ffffff !important;
            }
            .rc-panel,
            .rc-kpi-card {
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
                break-inside: avoid;
            }
        }
    </style>
@endpush

@section('title')
    <h1>
        Ringkasan Cerdas {{ SebutanDesa('[Desa]') }}
        <small>Ruang Data &amp; Ringkasan Otomatis</small>
    </h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ ci_route('statistik') }}">Statistik</a></li>
    <li class="active">Ringkasan Cerdas</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="rc-toolbar rc-no-print clearfix">
        <div class="pull-left">
            <span class="label {{ $pengaturan['aktif'] ? 'label-success' : 'label-default' }}" style="font-size: 12px; padding: 5px 8px;">
                <i class="fa {{ $pengaturan['aktif'] ? 'fa-globe' : 'fa-lock' }}"></i>
                Publikasi Tema &amp; API: {{ $pengaturan['aktif'] ? 'Aktif' : 'Nonaktif' }}
            </span>
            <small class="text-muted" id="rc-last-updated" style="margin-left: 8px;">
                Diperbarui: {{ ! empty($angka_kunci['diperbarui_pada']) ? date('d/m/Y H:i', strtotime($angka_kunci['diperbarui_pada'])) : '-' }}
            </small>
        </div>
        <div class="pull-right">
            @if ($pengaturan['aktif'])
                <a href="{{ $api_publik_url }}" target="_blank" class="btn btn-sm btn-default">
                    <i class="fa fa-code"></i> API Publik
                </a>
            @endif
            @if ($can_update)
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalPublikasi">
                    <i class="fa fa-cog"></i> Pengaturan Publikasi
                </button>
            @endif
            <button type="button" class="btn btn-sm btn-default" onclick="window.print()">
                <i class="fa fa-print"></i> Cetak Laporan
            </button>
        </div>
    </div>

    {{-- 4 KPI Utama (sesuai mockup #12406) --}}
    @php
        $kpiUtama = [
            ['key' => 'penduduk', 'style' => 'is-primary', 'icon' => 'fa-users'],
            ['key' => 'surat', 'style' => 'is-primary', 'icon' => 'fa-envelope-open-o'],
            ['key' => 'pengaduan', 'style' => ($angka_kunci['pengaduan']['lewat_7_hari'] ?? 0) > 0 ? 'is-warning' : 'is-primary', 'icon' => 'fa-comments-o'],
            ['key' => 'anggaran', 'style' => 'is-success', 'icon' => 'fa-pie-chart'],
        ];
        $kpiSekunder = [
            ['key' => 'keluarga', 'icon' => 'fa-home'],
            ['key' => 'bantuan', 'icon' => 'fa-handshake-o'],
            ['key' => 'rentan', 'icon' => 'fa-wheelchair'],
            ['key' => 'pembangunan', 'icon' => 'fa-building-o'],
        ];
    @endphp

    <div class="rc-kpi-grid" id="rc-kpi-utama">
        @foreach ($kpiUtama as $def)
            @php $item = $angka_kunci[$def['key']] ?? []; @endphp
            <div class="rc-kpi-col">
                <div class="rc-kpi-card {{ $def['style'] }}" data-kpi="{{ $def['key'] }}">
                    <div class="rc-kpi-label"><i class="fa {{ $def['icon'] }}"></i> {{ $item['label'] ?? ucfirst($def['key']) }}</div>
                    <div class="rc-kpi-value" data-kpi-value>
                        @if ($def['key'] === 'anggaran')
                            {{ number_format((float) ($item['nilai'] ?? 0), 1, ',', '.') }}%
                        @else
                            {{ number_format((int) ($item['nilai'] ?? 0), 0, ',', '.') }}
                        @endif
                    </div>
                    <div class="rc-kpi-meta {{ $item['arah'] ?? 'stabil' }}" data-kpi-meta>
                        {{ $item['keterangan'] ?? '-' }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- 4 KPI Tambahan (keluarga, bantuan, lansia/rentan, pembangunan) --}}
    <div class="rc-kpi-grid" id="rc-kpi-sekunder">
        @foreach ($kpiSekunder as $def)
            @php $item = $angka_kunci[$def['key']] ?? []; @endphp
            <div class="rc-kpi-col">
                <div class="rc-kpi-card is-secondary" data-kpi="{{ $def['key'] }}">
                    <div class="rc-kpi-label"><i class="fa {{ $def['icon'] }}"></i> {{ $item['label'] ?? ucfirst($def['key']) }}</div>
                    <div class="rc-kpi-value" data-kpi-value>{{ number_format((int) ($item['nilai'] ?? 0), 0, ',', '.') }}</div>
                    <div class="rc-kpi-meta {{ $item['arah'] ?? 'stabil' }}" data-kpi-meta>{{ $item['keterangan'] ?? '-' }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Panel Utama 2 Kolom --}}
    <div class="row">
        {{-- Kiri: Ringkasan Otomatis --}}
        <div class="col-md-5">
            <div class="rc-panel">
                <div class="rc-panel-header">
                    <h3 class="rc-panel-title">Ringkasan Otomatis (Bisa Disalin ke Laporan)</h3>
                    <div class="rc-no-print">
                        <button type="button" class="btn btn-xs btn-default" id="btn-salin-ringkasan" title="Salin ke clipboard">
                            <i class="fa fa-copy"></i> Salin
                        </button>
                        <button type="button" class="btn btn-xs btn-default" onclick="window.print()" title="Cetak ringkasan">
                            <i class="fa fa-print"></i> Cetak
                        </button>
                        <button type="button" class="btn btn-xs btn-primary" id="btn-perbarui-ringkasan" title="Hitung ulang data">
                            <i class="fa fa-refresh"></i> Perbarui
                        </button>
                    </div>
                </div>
                <div class="rc-panel-body">
                    <textarea id="rc-narasi-text" class="rc-summary-box" aria-label="Narasi Ringkasan Otomatis">{{ $ringkasan['paragraf'] ?? '' }}</textarea>

                    <ul class="rc-summary-list" id="rc-narasi-list">
                        @foreach ($ringkasan['kalimat'] ?? [] as $kalimat)
                            <li>{{ $kalimat }}</li>
                        @endforeach
                    </ul>

                    <div class="rc-no-print" style="margin-top: 14px; padding-top: 12px; border-top: 1px solid #e2e8f0;">
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">
                            Integrasi Beranda Tema
                        </div>
                        <div class="rc-code-snippet">&#64;include('web.partials.ringkasan_cerdas')</div>
                        <small class="text-muted">Tambahkan baris ini pada tema OpenSID atau konsumsi endpoint JSON publik di atas.</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kanan: Ruang Data --}}
        <div class="col-md-7">
            <div class="rc-panel">
                <div class="rc-panel-header">
                    <h3 class="rc-panel-title">Ruang Data &middot; Pilih Topik</h3>
                    <span class="badge bg-blue" id="rc-dataset-count">{{ count($datasets) }} dataset</span>
                </div>
                <div class="rc-panel-body">
                    <div class="rc-no-print">
                        <div class="rc-topic-pills" id="rc-topic-pills">
                            @foreach ($topik_list as $topik)
                                <button type="button"
                                    class="rc-pill {{ $topik_aktif === $topik['slug'] ? 'active' : '' }}"
                                    data-topik="{{ $topik['slug'] }}">
                                    <i class="fa {{ $topik['icon'] }}"></i> {{ $topik['label'] }}
                                </button>
                            @endforeach
                        </div>

                        <div class="form-group" style="margin-bottom: 12px;">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                <input type="text"
                                    id="rc-search-dataset"
                                    class="form-control input-sm"
                                    placeholder="Cari dataset (mis. penduduk, usia, surat, apbdes)..."
                                    value="{{ $cari }}">
                            </div>
                        </div>
                    </div>

                    <div class="rc-dataset-list" id="rc-dataset-list">
                        @forelse ($semua_dataset as $ds)
                            @php
                                $isPublik = in_array($ds['slug'], $pengaturan['dataset'] ?? [], true);
                                $hidden = ($topik_aktif !== 'semua' && $ds['topik'] !== $topik_aktif)
                                    || ($cari !== '' && stripos($ds['judul'] . ' ' . $ds['deskripsi'] . ' ' . $ds['topik_label'], $cari) === false);
                            @endphp
                            <div class="rc-dataset-row"
                                data-slug="{{ $ds['slug'] }}"
                                data-topik="{{ $ds['topik'] }}"
                                data-search="{{ strtolower($ds['judul'] . ' ' . $ds['deskripsi'] . ' ' . $ds['topik_label']) }}"
                                style="{{ $hidden ? 'display:none;' : '' }}">
                                <div>
                                    <div class="rc-dataset-title">
                                        {{ $ds['judul'] }}
                                        @if ($isPublik && $pengaturan['aktif'])
                                            <span class="label label-success" style="font-size: 10px; margin-left: 4px;">Publik</span>
                                        @endif
                                    </div>
                                    <div class="rc-dataset-desc">
                                        <span class="label label-default" style="font-size: 10px;">{{ $ds['topik_label'] }}</span>
                                        {{ $ds['deskripsi'] }}
                                    </div>
                                </div>
                                <div class="rc-dataset-actions rc-no-print">
                                    <button type="button"
                                        class="btn btn-xs btn-primary btn-lihat-dataset"
                                        data-slug="{{ $ds['slug'] }}"
                                        data-judul="{{ $ds['judul'] }}">
                                        <i class="fa fa-bar-chart"></i> Lihat
                                    </button>
                                    <a href="{{ ci_route('ringkasan_cerdas.unduh', $ds['slug']) }}?format=csv"
                                        class="btn btn-xs btn-default"
                                        title="Unduh CSV">
                                        <i class="fa fa-download"></i> CSV
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center">Belum ada dataset tersedia.</p>
                        @endforelse
                        <div id="rc-dataset-empty" class="text-muted text-center" style="display:none; padding: 20px;">
                            Tidak ada dataset yang cocok dengan filter pencarian.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Preview Dataset (Grafik + Tabel + Unduh) --}}
    <div class="modal fade" id="modalDataset" tabindex="-1" role="dialog" aria-labelledby="modalDatasetLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="modalDatasetLabel">Pratinjau Dataset</h4>
                    <small class="text-muted" id="modalDatasetDesc"></small>
                </div>
                <div class="modal-body">
                    <div id="modalDatasetLoading" class="text-center" style="padding: 30px;">
                        <i class="fa fa-spinner fa-spin fa-2x"></i>
                        <p class="text-muted">Memuat data...</p>
                    </div>
                    <div id="modalDatasetContent" style="display:none;">
                        <div class="clearfix" style="margin-bottom: 12px;">
                            <div class="pull-left">
                                <span class="label label-info" id="modalDatasetTopik"></span>
                                <small class="text-muted" id="modalDatasetUpdated" style="margin-left: 6px;"></small>
                            </div>
                            <div class="pull-right">
                                <a href="#" id="btn-download-csv" class="btn btn-xs btn-success">
                                    <i class="fa fa-file-text-o"></i> Unduh CSV
                                </a>
                                <a href="#" id="btn-download-xlsx" class="btn btn-xs btn-primary">
                                    <i class="fa fa-file-excel-o"></i> Unduh Excel
                                </a>
                            </div>
                        </div>

                        <div id="rc-chart" class="rc-chart-box"></div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-condensed" id="rc-table">
                                <thead></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div id="modalDatasetError" class="alert alert-danger" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Pengaturan Publikasi --}}
    @if ($can_update)
        <div class="modal fade" id="modalPublikasi" tabindex="-1" role="dialog" aria-labelledby="modalPublikasiLabel">
            <div class="modal-dialog modal-lg" role="document">
                {!! form_open(ci_route('ringkasan_cerdas.simpan_pengaturan'), ['class' => 'modal-content']) !!}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="modalPublikasiLabel">Pengaturan Publikasi Ringkasan Cerdas</h4>
                    </div>
                    <div class="modal-body">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="publik_aktif" value="1" {{ $pengaturan['aktif'] ? 'checked' : '' }}>
                                <strong>Aktifkan publikasi ke situs web &amp; API tema publik</strong>
                            </label>
                            <p class="help-block" style="margin-top: 2px;">
                                Bila dinonaktifkan, endpoint publik <code>/ringkasan-cerdas/api</code> akan mengembalikan status 403 dan partial tema disembunyikan.
                            </p>
                        </div>

                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="publik_narasi" value="1" {{ $pengaturan['narasi'] ? 'checked' : '' }}>
                                Tampilkan ringkasan otomatis (narasi bahasa Indonesia) pada tampilan publik
                            </label>
                        </div>

                        <hr>
                        <div class="row">
                            <div class="col-md-5">
                                <label>Indikator Angka Kunci yang Dipublikasikan</label>
                                @foreach ($semua_indikator as $kode => $label)
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="indikator[]" value="{{ $kode }}"
                                                {{ in_array($kode, $pengaturan['indikator'] ?? [], true) ? 'checked' : '' }}>
                                            {{ $label }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-7">
                                <label>Dataset Ruang Data yang Boleh Diakses &amp; Diunduh Publik</label>
                                @foreach ($semua_dataset as $ds)
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="dataset[]" value="{{ $ds['slug'] }}"
                                                {{ in_array($ds['slug'], $pengaturan['dataset'] ?? [], true) ? 'checked' : '' }}>
                                            <strong>{{ $ds['judul'] }}</strong>
                                            <small class="text-muted">({{ $ds['topik_label'] }})</small>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <hr>
                        <label>Endpoint API Publik</label>
                        <div class="rc-code-snippet">{{ $api_publik_url }}</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-save"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (function ($) {
            var activeTopik = @json($topik_aktif);
            var urlPerbarui = @json(ci_route('ringkasan_cerdas.perbarui'));
            var urlDatasetTpl = @json(ci_route('ringkasan_cerdas.dataset', '__SLUG__'));
            var urlUnduhTpl = @json(ci_route('ringkasan_cerdas.unduh', '__SLUG__'));
            var chartInstance = null;

            function formatAngka(n) {
                return Number(n || 0).toLocaleString('id-ID');
            }

            function formatDesimal(n) {
                return Number(n || 0).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
            }

            function applyFilter() {
                var cari = ($('#rc-search-dataset').val() || '').toLowerCase().trim();
                var visibleCount = 0;

                $('#rc-dataset-list .rc-dataset-row').each(function () {
                    var $row = $(this);
                    var topik = $row.data('topik');
                    var haystack = String($row.data('search') || '');
                    var matchTopik = (activeTopik === 'semua' || topik === activeTopik);
                    var matchCari = (cari === '' || haystack.indexOf(cari) !== -1);

                    if (matchTopik && matchCari) {
                        $row.show();
                        visibleCount++;
                    } else {
                        $row.hide();
                    }
                });

                $('#rc-dataset-count').text(visibleCount + ' dataset');
                $('#rc-dataset-empty').toggle(visibleCount === 0);
            }

            $('#rc-topic-pills').on('click', '.rc-pill', function () {
                $('#rc-topic-pills .rc-pill').removeClass('active');
                $(this).addClass('active');
                activeTopik = $(this).data('topik');
                applyFilter();
            });

            $('#rc-search-dataset').on('input', function () {
                applyFilter();
            });

            // Salin narasi ke clipboard
            $('#btn-salin-ringkasan').on('click', function () {
                var text = $('#rc-narasi-text').val() || '';
                if (!text) return;

                var notifyOk = function () {
                    if (window.Swal) {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Ringkasan disalin ke clipboard', showConfirmButton: false, timer: 2000 });
                    } else {
                        alert('Ringkasan disalin ke clipboard.');
                    }
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(notifyOk).catch(function () {
                        $('#rc-narasi-text').trigger('select');
                        document.execCommand('copy');
                        notifyOk();
                    });
                } else {
                    $('#rc-narasi-text').trigger('select');
                    document.execCommand('copy');
                    notifyOk();
                }
            });

            // Perbarui KPI & ringkasan otomatis via AJAX
            $('#btn-perbarui-ringkasan').on('click', function () {
                var $btn = $(this);
                var originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memuat...');

                var postData = {};
                if (typeof csrfParam !== 'undefined' && typeof getCsrfToken === 'function') {
                    postData[csrfParam] = getCsrfToken();
                }

                $.post(urlPerbarui, postData, function (res) {
                    if (res && res.status === 'ok') {
                        var angka = res.angka_kunci || {};
                        Object.keys(angka).forEach(function (k) {
                            if (k === 'diperbarui_pada') return;
                            var item = angka[k];
                            var $card = $('[data-kpi="' + k + '"]');
                            if (!$card.length) return;

                            var valText = (k === 'anggaran') ? (formatDesimal(item.nilai) + '%') : formatAngka(item.nilai);
                            $card.find('[data-kpi-value]').text(valText);
                            $card.find('[data-kpi-meta]')
                                .removeClass('naik turun peringatan stabil')
                                .addClass(item.arah || 'stabil')
                                .text(item.keterangan || '-');
                        });

                        var ringkasan = res.ringkasan || {};
                        $('#rc-narasi-text').val(ringkasan.paragraf || '');
                        var $list = $('#rc-narasi-list').empty();
                        (ringkasan.kalimat || []).forEach(function (kal) {
                            $list.append($('<li>').text(kal));
                        });
                        if (angka.diperbarui_pada) {
                            $('#rc-last-updated').text('Diperbarui: ' + angka.diperbarui_pada);
                        }
                    }
                }, 'json').fail(function () {
                    alert('Gagal memperbarui ringkasan. Silakan coba kembali.');
                }).always(function () {
                    $btn.prop('disabled', false).html(originalHtml);
                });
            });

            // Pratinjau dataset (Highcharts + Tabel)
            $(document).on('click', '.btn-lihat-dataset', function () {
                var slug = $(this).data('slug');
                var judul = $(this).data('judul');

                $('#modalDatasetLabel').text(judul);
                $('#modalDatasetDesc').text('');
                $('#modalDatasetContent').hide();
                $('#modalDatasetError').hide();
                $('#modalDatasetLoading').show();
                $('#btn-download-csv').attr('href', urlUnduhTpl.replace('__SLUG__', encodeURIComponent(slug)) + '?format=csv');
                $('#btn-download-xlsx').attr('href', urlUnduhTpl.replace('__SLUG__', encodeURIComponent(slug)) + '?format=xlsx');
                $('#modalDataset').modal('show');

                $.getJSON(urlDatasetTpl.replace('__SLUG__', encodeURIComponent(slug)), function (res) {
                    if (!res || res.status !== 'ok' || !res.data) {
                        $('#modalDatasetError').text('Data tidak tersedia.').show();
                        return;
                    }

                    var d = res.data;
                    var meta = d.meta || {};
                    $('#modalDatasetDesc').text(meta.deskripsi || '');
                    $('#modalDatasetTopik').text(meta.topik_label || '');
                    $('#modalDatasetUpdated').text('Diperbarui: ' + (d.diperbarui_pada || '-'));

                    // Render tabel
                    var $thead = $('#rc-table thead').empty();
                    var $tbody = $('#rc-table tbody').empty();
                    var $hr = $('<tr>');
                    (d.columns || []).forEach(function (c) {
                        $hr.append($('<th>').text(c));
                    });
                    $thead.append($hr);

                    if ((d.rows || []).length === 0) {
                        $tbody.append($('<tr>').append($('<td>').attr('colspan', (d.columns || []).length || 1).addClass('text-center text-muted').text('Belum ada data untuk ditampilkan.')));
                    } else {
                        d.rows.forEach(function (row) {
                            var $tr = $('<tr>');
                            row.forEach(function (cell) {
                                var text = (typeof cell === 'number') ? cell.toLocaleString('id-ID') : String(cell);
                                $tr.append($('<td>').text(text));
                            });
                            $tbody.append($tr);
                        });
                    }

                    // Render Highcharts
                    if (chartInstance && typeof chartInstance.destroy === 'function') {
                        chartInstance.destroy();
                        chartInstance = null;
                    }

                    var ch = d.chart || {};
                    if (window.Highcharts) {
                        var options = {
                            chart: { type: ch.type || 'column' },
                            title: { text: meta.judul || judul },
                            credits: { enabled: false },
                            tooltip: { shared: (ch.type !== 'pie') },
                            plotOptions: {
                                pie: {
                                    allowPointSelect: true,
                                    cursor: 'pointer',
                                    dataLabels: { enabled: true, format: '<b>{point.name}</b>: {point.y} ({point.percentage:.1f}%)' }
                                }
                            },
                            series: ch.series || []
                        };

                        if ((ch.type || 'column') !== 'pie') {
                            options.xAxis = { categories: ch.categories || [] };
                            options.yAxis = { title: { text: meta.satuan || 'Jumlah' } };
                        }

                        chartInstance = Highcharts.chart('rc-chart', options);
                    }

                    $('#modalDatasetContent').show();
                }).fail(function () {
                    $('#modalDatasetError').text('Gagal memuat data dataset dari server.').show();
                }).always(function () {
                    $('#modalDatasetLoading').hide();
                });
            });

            applyFilter();
        })(jQuery);
    </script>
@endpush
