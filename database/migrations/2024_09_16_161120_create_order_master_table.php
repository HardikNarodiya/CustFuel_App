<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Order_Master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->unsignedBigInteger('Custid')->index(); //Save value of Customer Id
            $table->foreign('Custid')->references('id')->on('Customer_Details')->onDelete('cascade');
            $table->string('Order_No')->nullable();
            $table->unsignedBigInteger('User_Id')->nullable(); //Save value of Authorized Person Id
            $table->unsignedTinyInteger('Product_No')->default(0);
            $table->string('Product_Name', 30)->nullable();
            $table->decimal('Volume', 10, 2)->default(0);
            $table->decimal('Amount', 30, 2)->default(0);
            $table->decimal('FuelAmount', 30, 2)->default(0);
            $table->decimal('Cust_Price', 30, 2)->default(0);
            $table->Integer('OTP')->nullable();
            // $table->string('Driver_Details', 250)->nullable();
            $table->string('Vehicle_No', 250)->nullable();
            $table->string('Driver_Name', 250)->nullable();
            $table->string('Driver_No', 250)->nullable();
            $table->string('Reference_No', 50)->nullable();
            $table->unsignedTinyInteger('Flag')->default(0); //ord_flag = 0 pending ,1 completed, 3 cancel
            $table->unsignedTinyInteger('Status')->default(0);
            $table->json('Order_Json')->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->string('Data1', 50)->nullable();
            $table->string('Data2', 50)->nullable();
            $table->string('Data3', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Order_Master');
    }
}
