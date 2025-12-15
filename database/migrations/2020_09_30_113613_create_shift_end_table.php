<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShiftEndTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ShiftEnd', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->unsignedBigInteger('Shift_Id');
            $table->dateTime('Open_Time')->nullable();
            $table->dateTime('Close_Time')->nullable();
            $table->unsignedTinyInteger('Status')->default(0);
            $table->string('Para1',50)->nullable();
            $table->string('Para2',50)->nullable();
            $table->dateTime('ReceivedDate')->nullable();
            $table->dateTime('SummaryDate')->nullable();
            $table->unique(['Sid', 'Shift_Id'], 'shift_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ShiftEnd');
    }
}
