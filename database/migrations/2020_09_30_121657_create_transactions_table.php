<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->string('Transaction_Id', 100);
            $table->dateTime('Transaction_Date')->nullable();
            // $table->unsignedBigInteger('Pump_Id')->index();
            // $table->foreign('Pump_Id')->references('id')->on('Pump_List')->onDelete('cascade');
            $table->unsignedTinyInteger('Pump_No')->default(0);
            $table->unsignedTinyInteger('Nozzle_No')->default(0);
            $table->unsignedTinyInteger('Tank_No')->default(0);
            $table->string('Product_Name', 30)->nullable();
            $table->decimal('Unit_Price', 10, 2)->default(0);
            $table->decimal('Volume', 10, 2)->default(0);
            $table->decimal('Amount', 10, 2)->default(0);
            $table->decimal('Start_Totalizer', 14, 2)->default(0);
            $table->decimal('End_Totalizer', 14, 2)->default(0);
            $table->string('MOP', 20)->nullable();
            $table->string('Card_No', 30)->nullable();
            $table->string('Carrier_Id', 30)->nullable();
            $table->string('Receipt', 30)->nullable();
            $table->unsignedTinyInteger('DSM_No')->default(0);
            $table->string('Remark', 30)->nullable();
            $table->unsignedTinyInteger('Send_SMS')->default(0);
            $table->string('Token', 30)->nullable();
            $table->unsignedTinyInteger('IsPrinted')->default(0);
            $table->unsignedTinyInteger('Preset_Type')->default(0);
            $table->decimal('Preset_Value', 10, 2)->default(0);
            $table->string('Clear_Time', 50)->nullable();
            $table->string('Vehicle_No', 50)->nullable();
            $table->string('Depo_No', 50)->nullable();
            $table->string('Tag_Id', 30)->nullable();
            $table->decimal('Odometer', 10, 2)->default(0);
            $table->decimal('Previous_Odometer', 10, 2)->default(0);
            $table->string('Driver_Id', 30)->nullable();
            $table->string('Route_Id', 30)->nullable();
            $table->string('Route_Id2', 30)->nullable();
            $table->string('Route_Id3', 30)->nullable();
            // $table->string('TotalRouteKm', 30)->nullable();
            $table->decimal('TotalRouteKm', 10, 2)->default(0);
            $table->string('Mobile_No', 50)->nullable();
            $table->decimal('Vat_Amount', 10, 2)->default(0);
            $table->decimal('Sale_Tax', 10, 2)->default(0);
            $table->decimal('Pure_Volume', 8, 2)->default(0);
            $table->decimal('2T_Volume', 8, 2)->default(0);
            $table->unsignedTinyInteger('Printer_No')->default(0);
            $table->unsignedTinyInteger('Vehicle_Type')->nullable();
            $table->string('MOP_Para1', 50)->nullable();
            $table->string('MOP_Para2', 50)->nullable();
            $table->string('MOP_Para3', 50)->nullable();
            $table->string('MOP_Para4', 50)->nullable();
            $table->string('MOP_Para5', 50)->nullable();
            $table->string('MOP_Para6', 50)->nullable();
            $table->dateTime('Start_Time')->nullable();
            $table->unsignedTinyInteger('Discount_Schema')->default(0);
            $table->unsignedTinyInteger('Discount_Type')->default(0);
            $table->string('Discount_Name', 50)->nullable();
            $table->decimal('Discount_Value', 50)->default(0);
            $table->dateTime('ReceivedDate')->nullable();
            $table->dateTime('SummaryDate')->nullable();
            $table->unique(['Sid', 'Transaction_Id'], 'transaction_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Transactions');
    }
}
