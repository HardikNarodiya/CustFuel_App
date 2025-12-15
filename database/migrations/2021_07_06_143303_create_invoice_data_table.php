<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Invoice_Data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->string('Invoice_No', 50)->nullable();
            $table->dateTime('Invoice_Generate_Date')->nullable();
            $table->dateTime('Receive_Date')->nullable();
            $table->tinyInteger('FCC_Ack')->default(0);
            $table->dateTime('FCC_Receive_Date')->nullable();
            $table->string('Para1',50)->nullable();
            $table->string('Para2',50)->nullable();
            $table->string('Para3',50)->nullable();
            $table->string('Para4',50)->nullable();
            $table->string('Para5',50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoice_data');
    }
}
