<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerPaymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Customer_Payment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Custid')->index();
            $table->foreign('Custid')->references('id')->on('Customer_Details')->onDelete('cascade');
            $table->string('Method', 50)->nullable();
            $table->string('Ref_No', 50)->nullable();
            $table->dateTime('Pay_Date')->nullable();
            $table->string('Description', 50)->nullable();
            $table->decimal('Amount', 10, 2)->default(0);
            $table->jsonb('Image')->nullable();
            $table->string('Remark')->nullable();
            $table->unsignedTinyInteger('Status')->default(0);
            $table->unsignedTinyInteger('Flag')->default(0);
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->jsonb('Json')->nullable();
            $table->string('Data1', 50)->nullable();
            $table->string('Data2', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Customer_Payment');
    }
}
