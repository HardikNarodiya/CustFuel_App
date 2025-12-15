<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsDeliverydataManualTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Deliverydata_Manual', function (Blueprint $table) {
            $table->unsignedBigInteger('Meter_No')->nullable();
            $table->unsignedBigInteger('Meter_Start')->nullable();
            $table->unsignedBigInteger('Meter_End')->nullable();
            // $table->unsignedBigInteger('Meter_start')->nullable();
            $table->unsignedBigInteger('Meter_Offloaded_Qty')->nullable();
            $table->jsonb('image',)->nullable();
            $table->json('extra',)->nullable();

       
         
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Deliverydata_Manual', function (Blueprint $table) {
            //
        });
    }
}
