<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerLedgerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Customer_Ledger', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Custid')->index();
            $table->foreign('Custid')->references('id')->on('Customer_Details')->onDelete('cascade');
            $table->string('EntryType')->nullable();   //Debit or credit
            $table->dateTime('DateTime')->nullable();
            $table->string('Ref_No', 50)->nullable();
            $table->decimal('Opening_bal', 10, 2)->default(0);
            $table->decimal('Closing_bal', 10, 2)->default(0);
            $table->decimal('Amount', 10, 2)->default(0);
            $table->string('Vehicle_No', 50)->nullable();
            $table->unsignedTinyInteger('Flag')->default(0);
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->jsonb('Json')->nullable();
            $table->string('Extra1', 50)->nullable();
            $table->string('Extra2', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Customer_Ledger');
    }
}
