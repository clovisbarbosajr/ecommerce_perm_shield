<?php

namespace Database\Seeders;

use App\Models\ProductAttr;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsAttributes extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $attrs = [
            [
                'title' => 'Thickness',
                'type' => 'select',
            ],
            [
                'title' => 'Length',
                'type' => 'select',
            ],
            [
                'title' => 'Width',
                'type' => 'select',
            ],
            [
                'title' => 'MATERIAL',
                'type' => 'select',
            ],
            [
                'title' => 'Color',
                'type' => 'color',
            ],
            [
                'title' => 'Variation',
                'type' => 'select',
            ],
            [
                'title' => 'Look',
                'type' => 'select',
            ],
            [
                'title' => 'Type',
                'type' => 'select',
            ],
            [
                'title' => 'Quantity',
                'type' => 'select',
            ],
        ];

        foreach ( $attrs as $attr ) {
            ProductAttr::create($attr);
        }
    }
}
