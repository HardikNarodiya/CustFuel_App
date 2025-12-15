<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehicleDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Vehicle_Details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Custid')->index(); //Save value of Customer Id
            $table->foreign('Custid')->references('id')->on('Customer_Details')->onDelete('cascade');
            $table->string('Vehicle_No', 50);
            $table->string('Driver_Name', 50);
            $table->string('Driver_No', 10)->nullable();
            $table->json('Vehicle_Json')->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Vehicle_Details');
    }
}
