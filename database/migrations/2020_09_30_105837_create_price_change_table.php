<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceChangeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Price_Change', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->dateTime('Date_Time')->nullable();
            $table->unsignedTinyInteger('Product_No')->default(0);
            $table->unsignedTinyInteger('Global_Id')->default(0);
            $table->decimal('New_Price', 8, 2)->default(0);
            $table->decimal('Old_Price', 8, 2)->default(0);
            $table->string('Status', 20)->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->dateTime('ToDate')->nullable();
            $table->dateTime('ROReceiveDate')->nullable();
            $table->string('PriceType', 50)->nullable();
            $table->string('Para1', 50)->nullable();
            $table->string('Para2', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Price_Change');
    }
}
