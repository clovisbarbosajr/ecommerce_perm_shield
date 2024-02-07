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
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->integer('id_customer');
            $table->string('address_name');
            $table->string('zipcode');
            $table->string('street');
            $table->string('number');
            $table->string('complement');
            $table->string('neighbourhood');
            $table->string('city');
            $table->string('state');
            $table->string('celphoneP');
            $table->string('celphoneS')->nullable();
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
        Schema::dropIfExists('customer_addresses');
    }
};
