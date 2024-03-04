<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Resource;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = Product::all();

        foreach ($products as $product) {
            Resource::create([
                'id_product' => $product->id,
                'title' => 'Instalation Manual',
                'file' => 'comum/Installation-Manual.pdf'
            ]);

            Resource::create([
                'id_product' => $product->id,
                'title' => 'Care and Maintenance',
                'file' => 'comum/Care-and-Maintenance.pdf'
            ]);

            Resource::create([
                'id_product' => $product->id,
                'title' => 'Warranty',
                'file' => 'comum/Warranty.pdf'
            ]);
        }
    }
}
