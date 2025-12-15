<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMduMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Mdu_Master', function (Blueprint $table) {
            $table->id();
            $table->string('Mdu_No', 120)->unique();
            $table->string('Supplypoint', 100)->nullable();
            $table->unsignedTinyInteger('Product_No')->default(0);
            $table->string('Product_Name', 30)->nullable();
            $table->unsignedSmallInteger('Country_Id')->index()->nullable();  //get country from division list
            $table->foreign('Country_Id')->references('id')->on('Division_List')->onDelete('cascade'); //get country from division list
            $table->string('Country', 30)->nullable(); //get country name from division list
            $table->string('Address', 100)->nullable();
            $table->decimal('Minmumordervolume', 8, 2)->default(0);
            $table->decimal('Netvolume', 8, 2)->default(0);
            $table->decimal('Capacity', 8, 2)->default(0);
            $table->decimal('Unitprice', 8, 2)->default(0);
            $table->decimal('Latitude', 11, 8)->nullable();
            $table->decimal('Longitude', 11, 8)->nullable();
            $table->dateTime('Createdate')->nullable();
            $table->json('Mdu_Json')->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->string('Data1', 50)->nullable();
            $table->string('Data2', 50)->nullable();
            $table->string('Data3', 50)->nullable();
            $table->string('Data4', 50)->nullable();
            $table->string('Data5', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Mdu_Master');
    }
}
