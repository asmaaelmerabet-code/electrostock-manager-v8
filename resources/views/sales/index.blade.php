@extends('layouts.app')

@section('title', 'Ventes')
@section('page-title', 'Historique des ventes')

@section('content')
    <div class="es-page-header">
        <h2>Ventes enregistrées</h2>
        <a href="{{ route('sales.create') }}" class="es-btn es-btn-primary">+ Enregistrer une vente</a>
    </div>

    <div class="es-card">
        <div class="es-card-body">
            <div class="table-responsive">
                <table class="es-table">
                    <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Date</th>
                        <th>Articles</th>
                        <th>Montant total</th>
                        <th>Profit</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td><code>{{ $sale->reference }}</code></td>
                            <td>{{ $sale->sold_at }}</td>
                            <td><span class="es-badge es-badge-grey">{{ $sale->items_count }}</span></td>
                            <td class="fw-semibold">{{ number_format($sale->total_amount, 2) }} MAD</td>
                            <td class="stock-ok">{{ number_format($sale->total_profit, 2) }} MAD</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="es-empty">Aucune vente enregistrée.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>{{ $sales->links() }}</div>
@endsection
