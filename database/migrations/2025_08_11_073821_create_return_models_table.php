<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReturnModelsTable extends Migration
{
    public function up()
    {
      Schema::table('accepts', function (Blueprint $table) {
    $table->foreignId('product_id')->constrained('products')->after('return_model_id');
    $table->foreignId('platform_id')->constrained('platforms')->after('product_id');
    $table->string('barcode')->nullable()->after('platform_id');

  
});

    }

    public function down()
    {
        Schema::dropIfExists('return_models');
    }
}
