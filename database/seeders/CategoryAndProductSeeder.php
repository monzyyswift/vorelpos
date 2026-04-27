<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryAndProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Mouse', 'slug' => 'mouse'],
            ['name' => 'Mousepad', 'slug' => 'mousepad'],
            ['name' => 'Keyboard', 'slug' => 'keyboard'],
            ['name' => 'Headphone', 'slug' => 'headphone'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $products = [
            ['name' => 'Logitech G304', 'category' => 'mouse', 'sku' => 'LOG-G304', 'price' => 450000, 'stock' => 15],
            ['name' => 'Razer DeathAdder', 'category' => 'mouse', 'sku' => 'RZ-DA', 'price' => 620000, 'stock' => 8],
            ['name' => 'Artisan Hien Soft', 'category' => 'mousepad', 'sku' => 'ART-HS', 'price' => 1200000, 'stock' => 5],
            ['name' => 'Keychron K2 Pro', 'category' => 'keyboard', 'sku' => 'KCH-K2P', 'price' => 1850000, 'stock' => 10],
            ['name' => 'HyperX Cloud II', 'category' => 'headphone', 'sku' => 'HPX-CH2', 'price' => 1350000, 'stock' => 12],
        ];

        foreach ($products as $p) {
            Product::create([
                'category_id' => Category::where('slug', $p['category'])->first()->id,
                'name' => $p['name'],
                'sku' => $p['sku'],
                'price' => $p['price'],
                'stock' => $p['stock'],
                'image' => null, // nanti diupload via admin
            ]);
        }
    }
}