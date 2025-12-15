<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDecanmasterData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Decanmaster_Data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->unsignedTinyInteger('Product_No')->index();
            $table->string('Product_Name', 50)->nullable();
            $table->dateTime('Start_Time')->nullable();
            $table->dateTime('End_Time')->nullable();
            $table->decimal('Start_Height', 8, 2)->default(0);
            $table->decimal('Start_Volume', 8, 2)->default(0);
            $table->decimal('End_Height', 8, 2)->default(0);
            $table->decimal('End_Volume', 8, 2)->default(0);
            $table->tinyInteger('Status')->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Create_By', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('decanmaster_data');
    }
}
