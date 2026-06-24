@extends('layouts.app')

@section('title', 'Produits')
@section('page-title', 'Produits')

@section('content')
    <div class="es-page-header">
        <h2>Liste des produits</h2>
        <a href="{{ route('products.create') }}" class="es-btn es-btn-primary">+ Ajouter un produit</a>
    </div>

    <form method="GET" class="es-filter-bar">
        <div class="es-form-grid">
            <div>
                <label class="es-form-label">Recherche</label>
                <input type="text" name="q" class="es-form-control" placeholder="Nom ou SKU..." value="{{ request('q') }}">
            </div>
            <div>
                <label class="es-form-label">Catégorie</label>
                <select name="category_id" class="es-form-select">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="es-form-label">Marque</label>
                <select name="brand_id" class="es-form-select">
                    <option value="">Toutes les marques</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex align-items-end">
                <label class="d-flex align-items-center gap-2 mb-2">
                    <input type="checkbox" value="1" name="low_stock" {{ request('low_stock') == '1' ? 'checked' : '' }}>
                    <span class="es-form-label mb-0">Stock bas uniquement</span>
                </label>
            </div>
            <div class="full-width">
                <div class="es-btn-group">
                    <button type="submit" class="es-btn es-btn-dark">Filtrer</button>
                    <a href="{{ route('products.index') }}" class="es-btn es-btn-outline">Réinitialiser</a>
                </div>
            </div>
        </div>
    </form>

    <div class="es-card">
        <div class="es-card-body">
            <div class="table-responsive">
                <table class="es-table">
                    <thead>
                    <tr>
                        <th>Nom</th>
                        <th>SKU</th>
                        <th>Catégorie</th>
                        <th>Marque</th>
                        <th>Stock</th>
                        <th>Coût</th>
                        <th>Prix vente</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td><code>{{ $product->sku }}</code></td>
                            <td><span class="es-badge es-badge-blue">{{ $product->category->name }}</span></td>
                            <td><span class="es-badge es-badge-dark">{{ $product->brand->name }}</span></td>
                            <td class="{{ $product->stock_quantity <= $product->low_stock_threshold ? 'stock-low' : 'stock-ok' }}">
                                {{ $product->stock_quantity }}
                            </td>
                            <td>{{ number_format($product->cost_price, 2) }} MAD</td>
                            <td>{{ number_format($product->sale_price, 2) }} MAD</td>
                            <td>
                                @if($product->is_active)
                                    <span class="es-badge es-badge-green">Actif</span>
                                @else
                                    <span class="es-badge es-badge-red">Inactif</span>
                                @endif
                            </td>
                            <td>
                                <div class="es-btn-group">
                                    <a href="{{ route('products.edit', $product) }}" class="es-btn es-btn-sm es-btn-warning">Modifier</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="es-btn es-btn-sm es-btn-danger">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="es-empty">Aucun produit trouvé.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>{{ $products->links() }}</div>
@endsection