<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\WarrantyCoverage;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WarrantyMultipleProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_warranty_can_have_multiple_products()
    {
        // Criar produtos de teste
        $product1 = Product::create([
            'id_category' => 1,
            'product_title' => 'Produto Teste 1',
            'product_slug' => 'produto-teste-1',
            'price' => 100.00,
        ]);

        $product2 = Product::create([
            'id_category' => 1,
            'product_title' => 'Produto Teste 2',
            'product_slug' => 'produto-teste-2',
            'price' => 200.00,
        ]);

        // Criar warranty
        $warranty = WarrantyCoverage::create([
            'first_name' => 'João',
            'last_name' => 'Silva',
            'email' => 'joao@teste.com',
            'phone' => '11999999999',
            'address_line_1' => 'Rua Teste, 123',
            'city' => 'São Paulo',
            'state' => 'SP',
            'zipcode' => '01234-567',
            'store_name' => 'Loja Teste',
            'invoice_file' => 'invoice.pdf',
            'status' => 'waiting',
        ]);

        // Adicionar produtos
        $products = [
            ['product_id' => $product1->id, 'quantity' => 2],
            ['product_id' => $product2->id, 'quantity' => 1],
        ];

        $warranty->attachProducts($products);

        // Verificar se os produtos foram adicionados
        $this->assertCount(2, $warranty->products);
        $this->assertEquals(2, $warranty->products->first()->pivot->quantity);
        $this->assertEquals(1, $warranty->products->last()->pivot->quantity);
        $this->assertEquals(3, $warranty->getTotalQuantity());
    }

    public function test_warranty_products_can_be_synced()
    {
        // Criar produtos de teste
        $product1 = Product::create([
            'id_category' => 1,
            'product_title' => 'Produto Teste 1',
            'product_slug' => 'produto-teste-1',
            'price' => 100.00,
        ]);

        $product2 = Product::create([
            'id_category' => 1,
            'product_title' => 'Produto Teste 2',
            'product_slug' => 'produto-teste-2',
            'price' => 200.00,
        ]);

        $product3 = Product::create([
            'id_category' => 1,
            'product_title' => 'Produto Teste 3',
            'product_slug' => 'produto-teste-3',
            'price' => 300.00,
        ]);

        // Criar warranty
        $warranty = WarrantyCoverage::create([
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'maria@teste.com',
            'phone' => '11888888888',
            'address_line_1' => 'Rua Teste, 456',
            'city' => 'Rio de Janeiro',
            'state' => 'RJ',
            'zipcode' => '20000-000',
            'store_name' => 'Loja Teste 2',
            'invoice_file' => 'invoice2.pdf',
            'status' => 'waiting',
        ]);

        // Adicionar produtos iniciais
        $initialProducts = [
            ['product_id' => $product1->id, 'quantity' => 1],
        ];

        $warranty->attachProducts($initialProducts);
        $this->assertCount(1, $warranty->products);

        // Sincronizar com novos produtos
        $newProducts = [
            ['product_id' => $product2->id, 'quantity' => 2],
            ['product_id' => $product3->id, 'quantity' => 3],
        ];

        $warranty->syncProducts($newProducts);

        // Verificar se os produtos foram sincronizados
        $this->assertCount(2, $warranty->products);
        $this->assertEquals(2, $warranty->products->first()->pivot->quantity);
        $this->assertEquals(3, $warranty->products->last()->pivot->quantity);
        $this->assertEquals(5, $warranty->getTotalQuantity());
    }

    public function test_backward_compatibility_methods()
    {
        // Criar produto de teste
        $product = Product::create([
            'id_category' => 1,
            'product_title' => 'Produto Teste',
            'product_slug' => 'produto-teste',
            'price' => 100.00,
        ]);

        // Criar warranty
        $warranty = WarrantyCoverage::create([
            'first_name' => 'Pedro',
            'last_name' => 'Oliveira',
            'email' => 'pedro@teste.com',
            'phone' => '11777777777',
            'address_line_1' => 'Rua Teste, 789',
            'city' => 'Belo Horizonte',
            'state' => 'MG',
            'zipcode' => '30000-000',
            'store_name' => 'Loja Teste 3',
            'invoice_file' => 'invoice3.pdf',
            'status' => 'waiting',
        ]);

        // Adicionar produto
        $warranty->attachProducts([
            ['product_id' => $product->id, 'quantity' => 2]
        ]);

        // Testar métodos de compatibilidade
        $this->assertNotNull($warranty->getFirstProduct());
        $this->assertEquals($product->id, $warranty->getFirstProduct()->id);
        $this->assertEquals(2, $warranty->getTotalQuantity());
    }
}

