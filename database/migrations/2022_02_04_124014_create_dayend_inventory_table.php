<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDayendInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DayEnd_Inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id',30)->nullable();
            $table->bigInteger('Day_Id');
            $table->unsignedTinyInteger('Tank_No');
            $table->decimal('Start_Volume', 8, 2)->default(0);
            $table->decimal('Start_TCVolume', 8, 2)->default(0);
            $table->decimal('Start_Ullage', 8, 2)->default(0);
            $table->decimal('Start_Height', 8, 2)->default(0);
            $table->decimal('Start_Water_Vol', 8, 2)->default(0);
            $table->decimal('Start_Water_Height', 8, 2)->default(0);
            $table->decimal('Start_Temp', 8, 2)->default(0);
            $table->decimal('End_Volume', 8, 2)->default(0);
            $table->decimal('End_TCVolume', 8, 2)->default(0);
            $table->decimal('End_Ullage', 8, 2)->default(0);
            $table->decimal('End_Height', 8, 2)->default(0);
            $table->decimal('End_Water_Vol', 8, 2)->default(0);
            $table->decimal('End_Water_Height', 8, 2)->default(0);
            $table->decimal('End_Temp', 8, 2)->default(0);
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
        Schema::dropIfExists('DayEnd_Inventory');
    }
}
