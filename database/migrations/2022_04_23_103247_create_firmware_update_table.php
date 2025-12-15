<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmwareUpdateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Firmware_Update', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('Type')->default(1);    // 1-BOS, 2-IO_Card, 3-Slave, 4-Keypad
            $table->string('Version', 50)->nullable();
            $table->string('Date', 50)->nullable();
            $table->string('File_Name', 100)->nullable();
            $table->dateTime('Upload_Date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Firmware_Update');
    }
}
