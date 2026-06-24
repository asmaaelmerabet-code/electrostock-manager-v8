@extends('layouts.app')

@section('title', 'Nouvelle vente')
@section('page-title', 'Enregistrer une vente')

@section('content')
    <form method="POST" action="{{ route('sales.store') }}" class="es-form-card">
        @csrf
        <div class="es-form-grid mb-4">
            <div>
                <label class="es-form-label">Date et heure</label>
                <input type="datetime-local" class="es-form-control" name="sold_at" value="{{ old('sold_at', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div>
                <label class="es-form-label">Notes (optionnel)</label>
                <input type="text" class="es-form-control" name="notes" value="{{ old('notes') }}" placeholder="Client, remarque...">
            </div>
        </div>

        <div class="es-card mb-4">
            <div class="es-card-header">
                <h3>Sélectionner les produits</h3>
            </div>
            <div class="es-card-body">
                <p class="text-muted small px-3 pt-3 mb-0">Indiquez une quantité &gt; 0 pour inclure le produit dans cette vente.</p>
                <div class="table-responsive">
                    <table class="es-table">
                        <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Marque</th>
                            <th>Stock</th>
                            <th>Prix</th>
                            <th style="width: 120px;">Quantité</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($products as $index => $product)
                            <tr>
                                <td>
                                    {{ $product->name }}
                                    <small class="text-muted d-block">{{ $product->sku }}</small>
                                    <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                                </td>
                                <td><span class="es-badge es-badge-blue">{{ $product->category->name }}</span></td>
                                <td><span class="es-badge es-badge-dark">{{ $product->brand->name }}</span></td>
                                <td class="{{ $product->stock_quantity <= $product->low_stock_threshold ? 'stock-low' : '' }}">{{ $product->stock_quantity }}</td>
                                <td>{{ number_format($product->sale_price, 2) }} MAD</td>
                                <td>
                                    <input type="number" min="0" max="{{ $product->stock_quantity }}" name="items[{{ $index }}][quantity]" class="es-form-control" value="{{ old("items.$index.quantity", 0) }}">
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="es-btn-group">
            <button type="submit" class="es-btn es-btn-primary">Enregistrer la vente</button>
            <a href="{{ route('sales.index') }}" class="es-btn es-btn-outline">Annuler</a>
        </div>
    </form>
@endsection
