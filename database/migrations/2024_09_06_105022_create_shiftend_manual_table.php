<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShiftendManualTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ShiftEnd_Manual', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->unsignedBigInteger('Shift_Id');
            $table->unsignedBigInteger('Shift_No');
            $table->dateTime('Open_Time')->nullable();
            $table->dateTime('Close_Time')->nullable();
            $table->unsignedTinyInteger('Status')->default(0);
            $table->jsonb('Pump_Json')->nullable();
            $table->jsonb('Tank_Json')->nullable();
            $table->jsonb('DSM_Deposit_Json')->nullable();
            $table->string('Para1', 50)->nullable();
            $table->string('Para2', 50)->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ShiftEnd_Manual');
    }
}
