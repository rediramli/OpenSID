{{-- Partial Ringkasan Cerdas Desa untuk digunakan oleh tema publik OpenSID --}}
@php
    $rcData = $ringkasan_cerdas ?? (new \App\Services\RingkasanCerdasService())->payloadPublik();
@endphp

@if (! empty($rcData['aktif']))
    <section class="rc-public-section" aria-label="Ringkasan Cerdas {{ $rcData['nama_desa'] ?? 'Desa' }}">
        <style>
            .rc-public-section {
                background: #ffffff;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 20px;
                margin: 20px 0;
                font-family: inherit;
                color: #1f2937;
            }
            .rc-public-header {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                margin-bottom: 16px;
            }
            .rc-public-title {
                margin: 0;
                font-size: 1.25rem;
                font-weight: 700;
                color: #111827;
            }
            .rc-public-updated {
                font-size: 0.85rem;
                color: #6b7280;
            }
            .rc-public-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 12px;
                margin-bottom: 16px;
            }
            .rc-public-card {
                background: #f9fafb;
                border: 1px solid #e5e7eb;
                border-radius: 10px;
                padding: 14px;
            }
            .rc-public-card-label {
                font-size: 0.72rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #6b7280;
                margin-bottom: 6px;
            }
            .rc-public-card-value {
                font-size: 1.5rem;
                font-weight: 700;
                color: #111827;
                line-height: 1.2;
            }
            .rc-public-card-note {
                font-size: 0.8rem;
                color: #059669;
                margin-top: 4px;
            }
            .rc-public-narrative {
                background: #eff6ff;
                border-left: 4px solid #2563eb;
                border-radius: 6px;
                padding: 12px 16px;
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 16px;
            }
            .rc-public-datasets {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 10px;
            }
            .rc-public-dataset-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                padding: 10px 12px;
                background: #ffffff;
            }
            .rc-public-dataset-title {
                font-size: 0.9rem;
                font-weight: 600;
                color: #111827;
            }
            .rc-public-dataset-topic {
                font-size: 0.75rem;
                color: #6b7280;
            }
            .rc-public-btn {
                display: inline-block;
                padding: 5px 10px;
                font-size: 0.8rem;
                font-weight: 600;
                border-radius: 6px;
                text-decoration: none;
                background: #2563eb;
                color: #ffffff;
                white-space: nowrap;
            }
            .rc-public-btn:hover {
                background: #1d4ed8;
                color: #ffffff;
            }
        </style>

        <div class="rc-public-header">
            <h2 class="rc-public-title">Ringkasan Cerdas {{ $rcData['nama_desa'] ?? 'Desa' }}</h2>
            <span class="rc-public-updated">
                Diperbarui: {{ ! empty($rcData['diperbarui_pada']) ? date('d/m/Y H:i', strtotime($rcData['diperbarui_pada'])) : '-' }}
            </span>
        </div>

        @if (! empty($rcData['angka_kunci']))
            <div class="rc-public-grid">
                @foreach ($rcData['angka_kunci'] as $key => $item)
                    <div class="rc-public-card">
                        <div class="rc-public-card-label">{{ $item['label'] ?? ucfirst($key) }}</div>
                        <div class="rc-public-card-value">
                            @if ($key === 'anggaran')
                                {{ number_format((float) ($item['nilai'] ?? 0), 1, ',', '.') }}%
                            @else
                                {{ number_format((int) ($item['nilai'] ?? 0), 0, ',', '.') }}
                            @endif
                        </div>
                        @if (! empty($item['keterangan']))
                            <div class="rc-public-card-note">{{ $item['keterangan'] }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if (! empty($rcData['ringkasan']['paragraf']))
            <div class="rc-public-narrative">
                <strong>Ringkasan Otomatis:</strong> {{ $rcData['ringkasan']['paragraf'] }}
            </div>
        @endif

        @if (! empty($rcData['datasets']))
            <div class="rc-public-datasets">
                @foreach ($rcData['datasets'] as $ds)
                    <div class="rc-public-dataset-item">
                        <div>
                            <div class="rc-public-dataset-title">{{ $ds['judul'] }}</div>
                            <div class="rc-public-dataset-topic">{{ $ds['topik_label'] }} · {{ $ds['satuan'] }}</div>
                        </div>
                        <a class="rc-public-btn" href="{{ ci_route('ringkasan-cerdas.unduh', $ds['slug']) }}?format=csv">CSV</a>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endif
