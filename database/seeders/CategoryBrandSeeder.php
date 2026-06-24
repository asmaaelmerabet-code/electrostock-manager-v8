<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoryBrandSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Smartphones',
            'Laptops',
            'Accessories',
            'TV & Audio',
            'Gaming',
        ];

        $brands = [
            'Samsung',
            'Apple',
            'Sony',
            'HP',
            'Dell',
            'Lenovo',
            'Xiaomi',
        ];

        foreach ($categories as $categoryName) {
            Category::firstOrCreate(['name' => $categoryName]);
        }

        foreach ($brands as $brandName) {
            Brand::firstOrCreate(['name' => $brandName]);
        }
    }
}
