<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WarrantyCoverage;
use App\Models\Product;

class WarrantyProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Exemplo de como usar a nova funcionalidade
        $warranty = WarrantyCoverage::first();

        if ($warranty) {
            // Adicionar múltiplos produtos a uma warranty
            $products = [
                ['product_id' => 1, 'quantity' => 2],
                ['product_id' => 2, 'quantity' => 1],
            ];

            $warranty->attachProducts($products);

            $this->command->info('Produtos adicionados à warranty com sucesso!');
        }
    }
}

