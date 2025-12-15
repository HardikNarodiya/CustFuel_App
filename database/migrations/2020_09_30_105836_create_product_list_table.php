<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Product_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->unsignedTinyInteger('Product_No')->index();
            // $table->foreign('Product_No')->references('Product_No')->on('Product_Detail')->onDelete('cascade');
            $table->string('Product_SAP_Code')->nullable();
            // $table->unsignedBigInteger('Product_Id')->index();
            // $table->foreign('Product_Id')->references('id')->on('Product_Detail')->onDelete('cascade');
            // $table->unsignedBigInteger('Global_Id')->index();
            // $table->foreign('Global_Id')->references('id')->on('Item_List')->onDelete('cascade');
            $table->string('Product_Name', 30)->nullable();
            $table->string('Product_Unit', 10)->nullable();
            $table->string('Product_Type', 20)->nullable();
            $table->string('Product_Color', 20)->nullable();
            $table->decimal('Reorder_Level', 8, 2)->default(0);
            $table->decimal('Price', 8, 2)->default(0);
            $table->unsignedTinyInteger('FCS_Update')->default(0);
            $table->unsignedTinyInteger('Send_Config')->default(0);
            $table->softDeletes();                                                                                                                                                                                                                                                                                                                                                                                                   
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Product_List');
    }
}
