<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNozzleListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Nozzle_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->unsignedTinyInteger('Nozzle_No');
            $table->unsignedTinyInteger('DU_No');
            $table->unsignedTinyInteger('Physical_Id');
            $table->string('Site_Id', 30)->nullable();
            $table->unsignedBigInteger('Pump_Id')->index();
            $table->foreign('Pump_Id')->references('id')->on('Pump_List')->onDelete('cascade');
            $table->unsignedBigInteger('Pump_No')->default(0);
            $table->unsignedTinyInteger('Product_No')->default(0);
            $table->unsignedTinyInteger('Pump_Product_No')->default(0);
            $table->unsignedTinyInteger('Tank_No')->default(0);
            $table->unsignedTinyInteger('Tank_No2')->default(0);
            $table->unsignedTinyInteger('FCS_Update')->default(0);
            $table->unsignedTinyInteger('Send_Config')->default(0);
            $table->string('UID', 30)->nullable();
            $table->dateTime('Date')->nullable();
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
        Schema::dropIfExists('Nozzle_List');
    }
}
