<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehicleMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Vehicle_Master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->string('Vehicle_No', 50);
            $table->string('Depo_No', 50)->nullable();
            $table->string('Make', 50)->nullable();
            $table->string('Model_No', 50)->nullable();
            $table->string('Chessis_No', 50)->nullable();
            $table->string('Tank_Capacity', 50)->nullable();
            $table->string('Product', 50)->nullable();
            $table->string('Tag_No', 50)->nullable();
            $table->string('LastOdometer', 50)->nullable();
            $table->string('Created_By', 50)->nullable();
            $table->dateTime('Created_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->unsignedTinyInteger('Flag')->default(0);
            $table->unique(['Sid', 'Vehicle_No'], 'vehicle_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Vehicle_Master');
    }
}
