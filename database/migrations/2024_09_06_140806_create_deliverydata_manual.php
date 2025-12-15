<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliverydataManual extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Deliverydata_Manual', function (Blueprint $table) {
              $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->unsignedBigInteger('Delivery_Id');
            $table->unsignedTinyInteger('Tank_No')->default(0);
            $table->unsignedTinyInteger('Product_No')->index();
            $table->dateTime('Start_Time')->nullable();
            $table->dateTime('End_Time')->nullable();
            $table->decimal('Start_Volume', 8, 2)->default(0);
            $table->decimal('End_Volume', 8, 2)->default(0);
            $table->decimal('Net_Volume', 8, 2)->default(0);
            $table->string('Invoice_No', 30)->nullable();
            $table->dateTime('Invoice_Date')->nullable();
            $table->decimal('Invoice_Qty', 8, 2)->default(0);
            $table->tinyInteger('Status')->nullable();
            $table->tinyInteger('Go_Status')->nullable();
            $table->string('Transaporter_Code', 30)->nullable();
            $table->string('Transaporter_Name', 30)->nullable();
            $table->string('Truck_No', 30)->nullable();
            $table->string('Driver_Name', 30)->nullable();
            $table->string('Product_SAP_Code', 50)->nullable();
            $table->dateTime('Sys_Gen_Time')->nullable();
            $table->decimal('Start_Tc_Volume', 8, 2)->default(0);
            $table->decimal('Start_Height', 8, 2)->default(0);
            $table->decimal('Start_Water_Vol', 8, 2)->default(0);
            $table->decimal('Start_Water_Height', 8, 2)->default(0);
            $table->decimal('Start_Temp', 8, 2)->default(0);
            $table->decimal('End_Tc_Volume', 8, 2)->default(0);
            $table->decimal('End_Height', 8, 2)->default(0);
            $table->decimal('End_Water_Vol', 8, 2)->default(0);
            $table->decimal('End_Water_Height', 8, 2)->default(0);
            $table->decimal('End_Temp', 8, 2)->default(0);
            $table->tinyInteger('Density_Valid')->default(0);
            $table->decimal('Density_Actual', 8, 2)->default(0);
            $table->decimal('Density_At15deg', 8, 2)->default(0);
            $table->decimal('Invoice_Density', 8, 2)->default(0);
            $table->string('Location_Name', 30)->nullable();
            $table->string('Compartment_Nos', 30)->nullable();
            $table->decimal('Manual_Density', 8, 2)->default(0);
            $table->decimal('Manual_Qty', 8, 2)->default(0);
            $table->string('Para1', 50)->nullable();
            $table->string('Para2', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Deliverydata_Manual');
    }
}
