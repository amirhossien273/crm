<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Product\App\Models\Product;
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Product::create([
            'name' => 'سایت ساز',
            'sku' => '1',
            'image' => null,  // عکس نمیخوایم
            'price' => 1,
            'stock' => 1,
            'category' => 1,
            'description' => '1',
        ]);
    }
}
