<div class="table-responsive">
    <table class="es-table">
        <thead>
        <tr>
            <th>Produit</th>
            <th>SKU</th>
            @if(!empty($showSubCategory))
                <th>Type</th>
            @endif
            <th>Marque</th>
            <th>Quantité</th>
            <th>Prix vente</th>
            <th>Statut</th>
        </tr>
        </thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td class="fw-semibold">{{ $product->name }}</td>
                <td><code>{{ $product->sku }}</code></td>
                @if(!empty($showSubCategory))
                    <td>
                        <span class="es-badge es-badge-grey">{{ $product->category->name }}</span>
                    </td>
                @endif
                <td><span class="es-badge es-badge-dark">{{ $product->brand->name }}</span></td>
                <td class="{{ $product->stock_quantity <= $product->low_stock_threshold ? 'stock-low' : 'stock-ok' }}">
                    {{ $product->stock_quantity }}
                </td>
                <td>{{ number_format($product->sale_price, 2) }} MAD</td>
                <td>
                    @if($product->is_active)
                        <span class="es-badge es-badge-green">Actif</span>
                    @else
                        <span class="es-badge es-badge-red">Inactif</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ !empty($showSubCategory) ? 7 : 6 }}" class="es-empty">{{ $emptyMessage ?? 'Aucun produit.' }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
