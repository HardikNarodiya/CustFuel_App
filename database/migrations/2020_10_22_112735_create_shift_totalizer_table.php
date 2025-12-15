<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShiftTotalizerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Shift_Totalizer', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->unsignedBigInteger('Record_Id');
            $table->dateTime('Record_Time')->nullable();
            $table->unsignedTinyInteger('DU_No')->default(0);
            $table->unsignedTinyInteger('Pump_No')->default(0);
            $table->unsignedTinyInteger('Nozzle_No')->default(0);
            $table->decimal('Start_Meter', 14, 2)->default(0);
            $table->unsignedTinyInteger('Start_Valid')->default(0);
            $table->decimal('End_Meter', 14, 2)->default(0);
            $table->unsignedTinyInteger('End_Valid')->default(0);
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
        Schema::dropIfExists('Shift_Totalizer');
    }
}
