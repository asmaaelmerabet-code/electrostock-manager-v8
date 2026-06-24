@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
    <div class="es-stat-grid">
        <div class="es-stat-card accent-blue">
            <div class="label">Profit journalier</div>
            <div class="value">{{ number_format($dailyProfit, 2) }}</div>
            <small class="text-muted">MAD</small>
        </div>
        <div class="es-stat-card accent-blue">
            <div class="label">Profit hebdomadaire</div>
            <div class="value">{{ number_format($weeklyProfit, 2) }}</div>
            <small class="text-muted">MAD</small>
        </div>
        <div class="es-stat-card accent-blue">
            <div class="label">Profit mensuel</div>
            <div class="value">{{ number_format($monthlyProfit, 2) }}</div>
            <small class="text-muted">MAD</small>
        </div>
        <div class="es-stat-card accent-grey">
            <div class="label">Revenu journalier</div>
            <div class="value">{{ number_format($dailyRevenue, 2) }}</div>
            <small class="text-muted">MAD</small>
        </div>
        <div class="es-stat-card accent-grey">
            <div class="label">Revenu hebdomadaire</div>
            <div class="value">{{ number_format($weeklyRevenue, 2) }}</div>
            <small class="text-muted">MAD</small>
        </div>
        <div class="es-stat-card accent-dark">
            <div class="label">Revenu mensuel</div>
            <div class="value">{{ number_format($monthlyRevenue, 2) }}</div>
            <small class="text-muted">MAD</small>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="es-card">
                <div class="es-card-header">
                    <h3>Produits les plus vendus</h3>
                </div>
                <div class="es-card-body">
                    <table class="es-table">
                        <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Quantité vendue</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($bestProducts as $row)
                            <tr>
                                <td>{{ $row->name }}</td>
                                <td><span class="es-badge es-badge-blue">{{ $row->sold_qty }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="es-empty">Aucune vente enregistrée.</td></tr>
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
                </div>
                <div class="es-card-body">
                    <table class="es-table">
                        <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Stock</th>
                            <th>Seuil</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td class="stock-low">{{ $product->stock_quantity }}</td>
                                <td>{{ $product->low_stock_threshold }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="es-empty">Aucune alerte.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
