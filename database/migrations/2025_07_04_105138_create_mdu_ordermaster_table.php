<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMduOrdermasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Mdu_Ordermaster', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Mduid')->index()->nullable();
            $table->foreign('Mduid')->references('id')->on('Mdu_Master')->onDelete('cascade');
            $table->string('Mdu_No', 30)->nullable();
            $table->unsignedBigInteger('Custid')->index(); //Save value of Customer Id
            $table->foreign('Custid')->references('id')->on('Customer_Details')->onDelete('cascade');
            $table->string('Order_No')->unique()->nullable();
            $table->unsignedBigInteger('User_Id')->nullable();
            $table->unsignedTinyInteger('Product_No')->default(0);
            $table->string('Product_Name', 30)->nullable();
            $table->decimal('Volume', 10, 2)->default(0);
            $table->decimal('Amount', 30, 2)->default(0);
            $table->decimal('FuelAmount', 30, 2)->default(0);
            $table->decimal('FuelVolume', 30, 2)->default(0);
            $table->decimal('Cust_Price', 30, 2)->default(0);
            $table->Integer('OTP')->nullable();
            $table->string('Vehicle_No', 250)->nullable();
            $table->string('Driver_Name', 250)->nullable();
            $table->string('Driver_No', 250)->nullable();
            $table->string('Reference_No', 50)->nullable();
            $table->dateTime('OrderDate')->nullable();
            $table->dateTime('CompleteOrderDate')->nullable();
            $table->unsignedTinyInteger('Flag')->default(0); //ord_flag = 0 pending ,1 completed, 3 cancel
            $table->unsignedTinyInteger('Status')->default(0);
            $table->unsignedTinyInteger('Ismobileorder')->default(0);  // 0 = web_order , 1 = mobile_order
            $table->dateTime('Datetime_Slot')->nullable();
            $table->json('Order_Json')->nullable();
            $table->decimal('Asset_latitude', 11, 8)->nullable();
            $table->decimal('Asset_longitude', 11, 8)->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->string('Data1', 50)->nullable();
            $table->string('Data2', 50)->nullable();
            $table->string('Data3', 50)->nullable();
            $table->string('Data4', 50)->nullable();
            $table->string('Data5', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Mdu_Ordermaster');
    }
}
