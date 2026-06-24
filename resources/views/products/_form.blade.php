@csrf

<div class="es-form-grid">
    <div>
        <label class="es-form-label">Nom du produit</label>
        <input type="text" name="name" class="es-form-control" value="{{ old('name', $product->name ?? '') }}" required>
    </div>

    <div>
        <label class="es-form-label">SKU (référence)</label>
        <input type="text" name="sku" class="es-form-control" value="{{ old('sku', $product->sku ?? '') }}" required>
    </div>

    <div>
        <label class="es-form-label">Catégorie</label>
        <select name="category_id" class="es-form-select" required>
            <option value="">— Choisir une catégorie —</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id ?? '') == $category->id) ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="es-form-label">Marque</label>
        <select name="brand_id" class="es-form-select" required>
            <option value="">— Choisir une marque —</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ (old('brand_id', $product->brand_id ?? '') == $brand->id) ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="es-form-label">Prix d'achat (MAD)</label>
        <input type="number" step="0.01" name="cost_price" class="es-form-control" value="{{ old('cost_price', $product->cost_price ?? '') }}" required>
    </div>

    <div>
        <label class="es-form-label">Prix de vente (MAD)</label>
        <input type="number" step="0.01" name="sale_price" class="es-form-control" value="{{ old('sale_price', $product->sale_price ?? '') }}" required>
    </div>

    <div>
        <label class="es-form-label">Quantité initiale en stock</label>
        <input type="number" name="stock_quantity" class="es-form-control" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required>
    </div>

    <div>
        <label class="es-form-label">Seuil d'alerte stock bas</label>
        <input type="number" name="low_stock_threshold" class="es-form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" required>
    </div>

    <div>
        <label class="es-form-label">Statut</label>
        <select name="is_active" class="es-form-select">
            <option value="1" {{ old('is_active', $product->is_active ?? 1) == 1 ? 'selected' : '' }}>Actif</option>
            <option value="0" {{ old('is_active', $product->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactif</option>
        </select>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="es-btn es-btn-primary">Enregistrer</button>
    <a href="{{ route('products.index') }}" class="es-btn es-btn-outline">Annuler</a>
</div>