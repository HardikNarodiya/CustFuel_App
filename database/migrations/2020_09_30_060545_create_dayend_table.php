<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDayendTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DayEnd', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id',30)->nullable();
            $table->bigInteger('Day_Id');
            $table->dateTime('Open_Time')->nullable();
            $table->dateTime('Close_Time')->nullable();
            $table->tinyInteger('Status')->nullable();
            $table->string('Para1',50)->nullable();
            $table->string('Para2',50)->nullable();
            $table->dateTime('ReceivedDate')->nullable();
            $table->dateTime('SummaryDate')->nullable();
            $table->unique(['Sid', 'Day_Id'], 'day_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DayEnd');
    }
}
