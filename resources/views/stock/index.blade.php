@extends('layouts.app')

@section('title', 'Stock')
@section('page-title', 'Gestion du stock')

@section('content')
    <div class="es-stat-grid">
        <div class="es-stat-card accent-blue">
            <div class="label">Téléphones</div>
            <div class="value">{{ $phoneStockTotal }}</div>
            <small class="text-muted">{{ $phones->count() }} produit(s)</small>
        </div>
        <div class="es-stat-card accent-dark">
            <div class="label">Ordinateurs portables</div>
            <div class="value">{{ $laptopStockTotal }}</div>
            <small class="text-muted">{{ $laptops->count() }} produit(s)</small>
        </div>
        <div class="es-stat-card accent-grey">
            <div class="label">Accessoires</div>
            <div class="value">{{ $accessoryStockTotal }}</div>
            <small class="text-muted">{{ $accessories->count() }} produit(s)</small>
        </div>
    </div>

    <div class="es-stock-tabs" role="tablist">
        <button type="button" class="es-stock-tab active" data-tab="phones">📱 Téléphones</button>
        <button type="button" class="es-stock-tab" data-tab="laptops">💻 Ordinateurs portables</button>
        <button type="button" class="es-stock-tab" data-tab="accessories">🔌 Accessoires</button>
    </div>

    <div class="es-stock-panel active" id="panel-phones">
        <div class="es-card">
            <div class="es-card-header">
                <h3>Stock — Téléphones</h3>
                <span class="badge-count">{{ $phones->count() }}</span>
            </div>
            <div class="es-card-body">
                @include('stock._product_table', ['products' => $phones, 'emptyMessage' => 'Aucun téléphone en stock.'])
            </div>
        </div>
    </div>

    <div class="es-stock-panel" id="panel-laptops">
        <div class="es-card">
            <div class="es-card-header">
                <h3>Stock — Ordinateurs portables</h3>
                <span class="badge-count">{{ $laptops->count() }}</span>
            </div>
            <div class="es-card-body">
                @include('stock._product_table', ['products' => $laptops, 'emptyMessage' => 'Aucun ordinateur portable en stock.'])
            </div>
        </div>
    </div>

    <div class="es-stock-panel" id="panel-accessories">
        <div class="es-card">
            <div class="es-card-header">
                <h3>Stock — Accessoires</h3>
                <span class="badge-count">{{ $accessories->count() }}</span>
            </div>
            <div class="es-card-body">
                @include('stock._product_table', ['products' => $accessories, 'emptyMessage' => 'Aucun accessoire en stock.'])
            </div>
        </div>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-lg-6">
            <div class="es-card">
                <div class="es-card-header">
                    <h3>Stock par marque</h3>
                </div>
                <div class="es-card-body">
                    <table class="es-table">
                        <thead>
                        <tr>
                            <th>Marque</th>
                            <th>Produits</th>
                            <th>Quantité totale</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($stockByBrand as $row)
                            <tr>
                                <td><span class="es-badge es-badge-dark">{{ $row->name }}</span></td>
                                <td>{{ $row->products_count }}</td>
                                <td class="fw-semibold">{{ $row->products_sum_stock_quantity ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="es-empty">Aucune donnée.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="es-card">
                <div class="es-card-header">
                    <h3>⚠ Alertes stock bas</h3>
                    <span class="badge-count">{{ $lowStockProducts->count() }}</span>
                </div>
                <div class="es-card-body">
                    <table class="es-table">
                        <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Stock</th>
                            <th>Seuil</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td><span class="es-badge es-badge-grey">{{ $product->category->name }}</span></td>
                                <td class="stock-low">{{ $product->stock_quantity }}</td>
                                <td>{{ $product->low_stock_threshold }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="es-empty">Aucune alerte.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.es-stock-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.es-stock-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.es-stock-panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById('panel-' + tab.dataset.tab).classList.add('active');
        });
    });
</script>
@endpush
