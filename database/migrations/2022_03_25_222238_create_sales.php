<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->integer('customer_address_id');
            $table->string('cupom_code')->nullable();
            $table->float('value_discount')->nullable();
            $table->float('value_total');
            $table->float('value_purchase');
            $table->float('value_shipping');
            $table->integer('shipping_type');
            $table->string('shipping_code');
            $table->integer('sale_status')->default('0')->comment('0: Aguardando pagamento, 1: Em preparação, 2: Enviado');
            $table->integer('payment_type')->nullable();
            $table->integer('payment_status')->default(0)->comment('0: Aguardando pagamento; 1: Pagamento recebido; 2: Pagamento Não Aprovado; 3: Pagamento estornado;');
            $table->string('payment_token')->nullable();
            $table->text('details')->nullable();
            $table->dateTime('payment_confirmed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales');
    }
};
