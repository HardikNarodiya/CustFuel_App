<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerTempTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Customer_Temp', function (Blueprint $table) {
            $table->id();
            $table->string('Name', 100)->nullable();
            $table->string('Mobile_No', 20)->unique()->nullable();
            $table->string('Email', 30)->unique()->nullable();
            $table->Integer('OTP')->nullable();
            $table->unsignedTinyInteger('Flag')->default(0);
            $table->unsignedTinyInteger('Status')->default(0);
            $table->unsignedTinyInteger('Isapprove')->default(0);
            $table->string('Cust_Type', 50)->nullable(); //App customer, web customer
            $table->json('Cust_Json1')->nullable();
            $table->json('Cust_Json2')->nullable();
            $table->json('Json')->nullable();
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
        Schema::dropIfExists('Customer_Temp');
    }
}
