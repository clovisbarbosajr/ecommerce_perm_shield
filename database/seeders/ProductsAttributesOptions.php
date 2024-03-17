<?php

namespace Database\Seeders;

use App\Models\ProductAttr;
use App\Models\ProductAttrOption;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsAttributesOptions extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $options = [];

        $thickness = ProductAttr::where('title', 'Thickness')->first();


        $length = ProductAttr::where('title', 'Length')->first();


        $width = ProductAttr::where('title', 'Width')->first();

        $material = ProductAttr::where('title', 'MATERIAL')->first();

        $color = ProductAttr::where('title', 'Color')->first();

        $variation = ProductAttr::where('title', 'Variation')->first();

        $look = ProductAttr::where('title', 'Look')->first();

        $type = ProductAttr::where('title', 'Type')->first();


        $quantity = ProductAttr::where('title', 'Quantity')->first();

        $options += [
            [
                'attr_id' => $thickness->id,
                'title' => '5.2mm',
                'background' => '',
            ],
            [
                'attr_id' => $thickness->id,
                'title' => '6.5mm',
                'background' => '',
            ],
            [
                'attr_id' => $thickness->id,
                'title' => '7mm',
                'background' => '',
            ],
            [
                'attr_id' => $length->id,
                'title' => '47"',
                'background' => '',
            ],
            [
                'attr_id' => $length->id,
                'title' => '48"',
                'background' => '',
            ],
            [
                'attr_id' => $length->id,
                'title' => '60"',
                'background' => '',
            ],
            [
                'attr_id' => $length->id,
                'title' => '94"',
                'background' => '',
            ],
            [
                'attr_id' => $width->id,
                'title' => '5"',
                'background' => '',
            ],
            [
                'attr_id' => $width->id,
                'title' => '- 10"',
                'background' => '',
            ],
            [
                'attr_id' => $width->id,
                'title' => '11" +"',
                'background' => '',
            ],
            [
                'attr_id' => $width->id,
                'title' => 'Up to 4"',
                'background' => '',
            ],
            [
                'attr_id' => $material->id,
                'title' => 'SPC',
                'background' => '',
            ],
            [
                'attr_id' => $material->id,
                'title' => 'WPC',
                'background' => '',
            ],
            [
                'attr_id' => $material->id,
                'title' => 'MDF',
                'background' => '',
            ],
            [
                'attr_id' => $material->id,
                'title' => 'IXPE',
                'background' => '',
            ],
            [
                'attr_id' => $material->id,
                'title' => 'POLLYETHYLENE',
                'background' => '',
            ],
            [
                'attr_id' => $color->id,
                'title' => 'BEIGE / TAN',
                'background' => 'Tan.jpg',
            ],
            [
                'attr_id' => $color->id,
                'title' => 'GREY',
                'background' => 'Grey.jpg',
            ],
            [
                'attr_id' => $color->id,
                'title' => 'BROWN',
                'background' => 'Brown.jpg',
            ],
            [
                'attr_id' => $color->id,
                'title' => 'WHITE',
                'background' => 'White.jpg',
            ],
            [
                'attr_id' => $color->id,
                'title' => 'BLACK',
                'background' => 'Black.jpg',
            ],
            [
                'attr_id' => $variation->id,
                'title' => 'SLIGHT',
                'background' => '',
            ],
            [
                'attr_id' => $variation->id,
                'title' => 'MODERATE',
                'background' => '',
            ],
            [
                'attr_id' => $variation->id,
                'title' => 'SUBSTANTIAL',
                'background' => '',
            ],
            [
                'attr_id' => $look->id,
                'title' => 'WOOD',
                'background' => '',
            ],
            [
                'attr_id' => $type->id,
                'title' => 'SOUNDPROOFING',
                'background' => '',
            ],
            [
                'attr_id' => $type->id,
                'title' => 'MOISTURE BARRIER',
                'background' => '',
            ],
            [
                'attr_id' => $quantity->id,
                'title' => '100 Sq. Ft.',
                'background' => '',
            ],
            [
                'attr_id' => $quantity->id,
                'title' => '500 Sq. Ft.',
                'background' => '',
            ],
        ];

        foreach ($options as $option) {
            ProductAttrOption::create($option);
        }
    }
}
