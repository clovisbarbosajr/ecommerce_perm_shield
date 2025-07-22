<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('warranty_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('warranty_id');
            $table->text('text')->nullable();
            $table->string('attachment')->nullable();
            $table->timestamps();

            $table->foreign('warranty_id')->references('id')->on('warranty_coverages')->onDelete('cascade');
        });
    }
    public function down()
    {
        Schema::dropIfExists('warranty_notes');
    }
};
