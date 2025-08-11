<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Migrar dados existentes para a nova tabela pivot
        $warranties = DB::table('warranty_coverages')
            ->whereNotNull('product_id')
            ->where('product_id', '!=', '')
            ->get();

        foreach ($warranties as $warranty) {
            if ($warranty->product_id) {
                DB::table('warranty_products')->insert([
                    'warranty_coverage_id' => $warranty->id,
                    'product_id' => $warranty->product_id,
                    'quantity' => $warranty->quantity ?? 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remover dados da tabela pivot
        DB::table('warranty_products')->truncate();
    }
};

