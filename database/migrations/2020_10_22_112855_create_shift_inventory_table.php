<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShiftInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Shift_Inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->unsignedBigInteger('Record_Id');
            $table->dateTime('Record_Time')->nullable();
            $table->unsignedTinyInteger('Tank_No')->default(0);
            $table->decimal('Start_Volume', 10, 2)->default(0);
            $table->decimal('Start_TcVolume', 10, 2)->default(0);
            $table->decimal('Start_Ullage', 10, 2)->default(0);
            $table->decimal('Start_Height', 10, 2)->default(0);
            $table->decimal('Start_Water_Vol', 10, 2)->default(0);
            $table->decimal('Start_Water_Height', 10, 2)->default(0);
            $table->decimal('Start_Temp', 10, 3)->default(0);
            $table->unsignedTinyInteger('Start_Density_Valid')->default(0);
            $table->decimal('Start_Density_Actual', 10, 2)->default(0);
            $table->decimal('Start_Density_At15Deg', 10, 2)->default(0);
            $table->unsignedTinyInteger('Start_Data_Valid')->default(0);
            $table->decimal('End_Volume', 10, 2)->default(0);
            $table->decimal('End_TcVolume', 10, 2)->default(0);
            $table->decimal('End_Ullage', 10, 2)->default(0);
            $table->decimal('End_Height', 10, 2)->default(0);
            $table->decimal('End_Water_Vol', 10, 2)->default(0);
            $table->decimal('End_Water_Height', 10, 2)->default(0);
            $table->decimal('End_Temp', 10, 2)->default(0);
            $table->unsignedTinyInteger('End_Density_Valid')->default(0);
            $table->decimal('End_Density_actual', 10, 2)->default(0);
            $table->decimal('End_Density_At15Deg', 10, 2)->default(0);
            $table->unsignedTinyInteger('End_Data_Valid')->default(0);
            $table->string('Para1',50)->nullable();
            $table->string('Para2',50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Shift_Inventory');
    }
}
