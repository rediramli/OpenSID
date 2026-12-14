@if (! empty($produk_unggulan))
    <div class="mb-4">
        <h3>Produk Unggulan</h3>
        <div class="row">
            @foreach ($produk_unggulan as $p)
                <div class="col-sm-3 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <b>{{ $p->nama }}</b>
                            <p class="text-sm">{{ $p->harga ? 'Rp. ' . number_format($p->harga) : '-' }} / {{ $p->satuan ?? '-' }}</p>
                            @if ($p->stok !== null)
                                <p class="text-sm">Stok: {{ $p->stok }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
