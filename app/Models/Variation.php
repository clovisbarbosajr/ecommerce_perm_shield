<?php

namespace App\Models;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Variation extends Model
{
    protected $table = 'product_variations';
    protected $fillable = [
        'id_product',
        'variation_title'
    ];

    public function getVariations($id_product)
    {
        $variations = $this::where('id_product', $id_product)
        ->where('active', 1)
        ->get();

        for ($q=0;$q<count($variations);$q++) {
            $variations[$q]->options =  $this->getVariationOptions($variations[$q]->id);
        }

        return $variations;
    }

    public function getVariationOptions($id_variation)
    {
        return DB::table('product_variations_options')
            ->where('id_variation', $id_variation)
            ->get();
    }

    public function handleVariationsToCart($variations)
    {
        $variationsHandled = [];
        foreach ($variations as $key => $value) {
            $exp = explode(':', $value);
            $variationsHandled[$exp[0]] = $exp[1];
        }

        return $variationsHandled;
    }

    public function removeVariations($id_variation)
    {
        $variation = $this::find($id_variation);
        $variation->delete();

        $options = DB::table('product_variations_options')->where('id_variation', $id_variation);

        $options->delete();

        return true;
    }

    public function updateTitle($title, $id_variation)
    {
        $variation = $this::find($id_variation);
        $variation->variation_title = $title;
        $variation->save();

        return true;
    }

    public function newVariation($id_product, $title)
    {
        return $this::create([
            'id_product' => $id_product,
            'variation_title' => $title
        ]);
    }

    public function updateOptionTitle($title, $id_option)
    {
        $option = DB::table('product_variations_options')
            ->where('id', $id_option)
            ->update(['variation_option_title' => $title]);

        return true;
    }

    public function createNewVariationOption($data)
    {
        if ($data->title) {
            if ($data->idVariation) {

                return DB::table('product_variations_options')
                    ->insertGetId(
                        ['id_variation' => $data->idVariation, 'variation_option_title' => $data->title]
                    );

            } else {
                throw new Exception('Para inserir uma opção é necessario ter um id de uma variação');
            }
        } else {
            throw new Exception('Para inserir uma opção é necessário ter um valor em titulo');
        }
    }

    public function removeOption($id_option)
    {
        DB::table('product_variations_options')
            ->where('id', $id_option)
            ->delete();

        return true;
    }
}
