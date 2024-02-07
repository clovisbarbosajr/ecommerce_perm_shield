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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('id_category');
            $table->string('product_title');
            $table->string('product_slug');
            $table->text('short_description')->nullable();
            $table->text('long_description')->nullable();
            $table->float('price_old')->nullable();
            $table->float('price');
            $table->integer('width')->default(18);
            $table->integer('height')->default(18);
            $table->integer('diameter')->default(18);
            $table->integer('weight')->default(18);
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
        Schema::dropIfExists('products');
    }
};
