<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Product_Detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('Product_No')->index();
            $table->string('Product_SAP_Code')->nullable();
            $table->string('Product_Name', 30)->nullable();
            $table->string('Product_Unit', 10)->nullable();
            $table->string('Product_Type', 20)->nullable();
            $table->string('Product_Color', 20)->nullable();
            $table->string('Created_By',50)->nullable();
            $table->dateTime('Created_Date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Product_Detail');
    }
}
