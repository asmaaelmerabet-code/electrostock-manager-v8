<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class StockController extends Controller
{
    public function index()
    {
        $phones = Product::with(['category', 'brand'])
            ->whereHas('category', fn ($q) => $q->where('name', 'Smartphones'))
            ->orderBy('name')
            ->get();

        $laptops = Product::with(['category', 'brand'])
            ->whereHas('category', fn ($q) => $q->where('name', 'Laptops'))
            ->orderBy('name')
            ->get();

        $accessories = Product::with(['category', 'brand'])
            ->whereHas('category', fn ($q) => $q->where('name', 'Accessories'))
            ->orderBy('name')
            ->get();

        $stockByBrand = Brand::whereHas('products')
            ->withCount('products')
            ->withSum('products', 'stock_quantity')
            ->orderBy('name')
            ->get();

        $lowStockProducts = Product::with(['category', 'brand'])
            ->lowStock()
            ->orderBy('stock_quantity')
            ->get();

        $phoneStockTotal = $phones->sum('stock_quantity');
        $laptopStockTotal = $laptops->sum('stock_quantity');
        $accessoryStockTotal = $accessories->sum('stock_quantity');

        return view('stock.index', compact(
            'phones',
            'laptops',
            'accessories',
            'stockByBrand',
            'lowStockProducts',
            'phoneStockTotal',
            'laptopStockTotal',
            'accessoryStockTotal'
        ));
    }
}
