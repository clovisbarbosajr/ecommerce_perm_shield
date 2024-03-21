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
        // $liteCollection = Product::where('id_category', 7)->get();
        // $plusCollection = Product::where('id_category', 8)->get();
        // $xlCollection = Product::where('id_category', 9)->get();
        // $squareStairNose = [80,81,82,83,84,85,86,87,88,89,90,91,92];
        // $luxuryVinylPlanks = Product::where('id_category', 7)->orWhere('id_category', 8)->orWhere('id_category', 9)->get();
        $soundShield = Product::where('product_slug', 'soundshield-max-premium-3mm-ixpe-padding')->first();
        Resource::create([
            'id_product' => $soundShield->id,
            'title' => 'Test Result',
            'file' => 'sound-shield/3mm-IXPE-IIC-75&-STC-78.pdf'
        ]);



        // foreach ($luxuryVinylPlanks as $product) {
        //     Resource::create([
        //         'id_product' => $product->id,
        //         'title' => 'Care and Maintenance',
        //         'file' => 'comum/Care-and-Maintenance.pdf'
        //     ]);

        //     Resource::create([
        //         'id_product' => $product->id,
        //         'title' => 'Warranty',
        //         'file' => 'comum/Warranty.pdf'
        //     ]);
        //     Resource::create([
        //         'id_product' => $product->id,
        //         'title' => 'Installation Manual',
        //         'file' => 'comum/Installation-Manual.pdf'
        //     ]);
        // }
        // foreach ($liteCollection as $product) {
        //     Resource::create([
        //         'id_product' => $product->id,
        //         'title' => 'Sell Sheet',
        //         'file' => 'lite-collection/Lite-sellsheet.pdf'
        //     ]);
        // }

        // foreach ($plusCollection as $product) {
        //     Resource::create([
        //         'id_product' => $product->id,
        //         'title' => 'Sell Sheet',
        //         'file' => 'one-plus-collection/oneplus-sellsheet.pdf'
        //     ]);
        // }
        // foreach ($xlCollection as $product) {
        //     Resource::create([
        //         'id_product' => $product->id,
        //         'title' => 'Sell Sheet',
        //         'file' => 'xl-collection/XL-sellsheet.pdf'
        //     ]);
        // }


        // Resource::create([
        //     'id_product' => 107,
        //     'title' => 'Test Result',
        //     'file' => 'test-result-ixpe/Underlayment15mm-test.pdf'
        // ]);

        // foreach ($squareStairNose as $product) {
        //     Resource::create([
        //         'id_product' => $product,
        //         'title' => 'Installation Manual',
        //         'file' => 'square-stair-nose/installation-manual-square-stair-nose.pdf'
        //     ]);
        // }
    }
}
