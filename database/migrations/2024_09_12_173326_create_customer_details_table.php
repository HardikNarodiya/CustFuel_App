<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Customer_Details', function (Blueprint $table) {
            $table->id();
            $table->string('Sid');
            // $table->unsignedBigInteger('Sid')->index();
            // $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Customer_No', 50);
            $table->string('Customer_Name', 50);
            $table->string('Mobile_No', 10)->nullable();
            $table->string('Email', 50)->nullable();
            $table->string('Field_Name', 50)->nullable();
            $table->jsonb('Discount_Jsonb')->nullable();
            $table->decimal('Opening_Balance', 10, 2)->nullable();
            $table->string('Customer_Type', 50)->nullable();
            $table->string('Country', 50)->nullable();
            $table->string('Address', 50)->nullable();
            $table->string('Company_Register_No', 50)->nullable();
            $table->decimal('Customer_Amount', 10, 2)->nullable();
            $table->string('Payment_Currency', 50)->nullable();
            $table->enum('Status', ['InActive', 'Active'])->default('Active');
            $table->unsignedTinyInteger('Flag')->default(0);
            $table->jsonb('Customer_Jsonb')->nullable();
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
        Schema::dropIfExists('Customer_Details');
    }
}
