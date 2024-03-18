<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\ProductVariationOption;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategoryToAttributeSeeder extends Seeder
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

            $category = Category::find($product->id_category);

            if ($category) {

                $variation = ProductVariation::create([
                    'id_product' => $product->id,
                    'variation_title' => 'Category'
                ]);

                ProductVariationOption::create([
                    'id_variation' => $variation->id,
                    'variation_option_title' => $category->category_slug
                ]);
            }
        }
    }
}
