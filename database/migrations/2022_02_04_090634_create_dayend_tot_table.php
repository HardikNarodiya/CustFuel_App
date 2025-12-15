<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDayendTotTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DayEnd_Totalizer', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id',30)->nullable();
            $table->bigInteger('Day_Id');
            $table->unsignedTinyInteger('Pump_No');
            $table->unsignedTinyInteger('Nozzle_No');
            $table->decimal('Start_Totalizer', 14, 2)->default(0);
            $table->decimal('End_Totalizer', 14, 2)->default(0);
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
        Schema::dropIfExists('DayEnd_Totalizer');
    }
}
