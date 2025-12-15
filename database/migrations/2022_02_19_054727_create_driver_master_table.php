<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDriverMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Driver_Master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->string('Driver_Id', 50);
            $table->string('Name', 50)->nullable();
            $table->string('DepoNo', 30)->nullable();
            $table->string('MobileNo', 50)->nullable();
            $table->string('Created_By', 50)->nullable();
            $table->dateTime('Created_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->unsignedTinyInteger('Flag')->default(0);
            $table->unique(['Sid', 'Driver_Id'], 'driver_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Driver_Master');
    }
}
