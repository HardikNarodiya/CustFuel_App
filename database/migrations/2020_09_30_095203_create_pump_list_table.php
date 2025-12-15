<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePumpListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Pump_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->unsignedTinyInteger('Pump_No');
            $table->unsignedTinyInteger('Pump_Type');
            $table->string('Site_Id', 50)->nullable();
            $table->string('Type', 30)->nullable();
            $table->unsignedTinyInteger('Loop_Id')->default(0);
            $table->unsignedTinyInteger('Phy_Add')->default(0);
            $table->unsignedTinyInteger('Phy_Opt_Add')->default(0);
            $table->unsignedTinyInteger('Price_Devider')->default(0);
            $table->unsignedTinyInteger('Amount_Devider')->default(0);
            $table->unsignedTinyInteger('Volume_Devider')->default(0);
            $table->unsignedTinyInteger('Meter_Devider')->default(0);
            $table->unsignedTinyInteger('Enable')->default(0);
            $table->unsignedTinyInteger('Status')->default(0);
            $table->decimal('Max_TrxVolume', 10, 2)->default(0);
            $table->decimal('Min_TrxVolume', 10, 2)->default(0);
            $table->decimal('Max_TrxAmount', 10, 2)->default(0);
            $table->dateTime('Status_Time')->nullable();
            $table->unsignedBigInteger('DU_Id')->index();
            $table->foreign('DU_Id')->references('id')->on('Dispenser_List')->onDelete('cascade');
            $table->unsignedBigInteger('DU_No')->default(0);
            $table->string('DU_Make', 30)->nullable();
            $table->unsignedTinyInteger('FCS_Update')->default(0);
            $table->unsignedTinyInteger('Send_Config')->default(0);
            $table->unsignedTinyInteger('Pump_Test_Flag')->default(0);
            $table->decimal('Pump_Test_Value', 10, 2)->default(0);
            $table->unsignedTinyInteger('Pump_Test_Time_Flag')->default(0);
            $table->string('Pump_Test_Time', 10)->nullable();
            $table->unsignedTinyInteger('TT_Receipt_Lock_Flag')->default(0);
            $table->string('TT_Receipt_Lock_Tm', 10)->nullable();
            $table->unsignedTinyInteger('NPND_Flag')->default(0);
            $table->unsignedTinyInteger('NPND_Type')->default(0);
            $table->decimal('NPND_Value', 10, 2)->default(0);
            $table->unsignedTinyInteger('NANF_Flag')->default(0);
            $table->unsignedTinyInteger('Product_Low_Flag')->default(0);
            $table->unsignedTinyInteger('Water_High_Flag')->default(0);            
            $table->unsignedTinyInteger('In_Delivery_Flag')->default(0);            
            $table->unsignedTinyInteger('Preset_Lock_Flag')->default(0);
            $table->decimal('Prest_Value', 10, 2)->default(0);
            $table->unsignedTinyInteger('Price_Lock_Flag')->default(0);
            $table->unsignedTinyInteger('Density_Lock_Flag')->default(0);
            $table->decimal('Density_Value', 10, 2)->default(0);
            $table->unsignedTinyInteger('ITPS_Lock')->default(0);
            $table->string('UID', 30)->nullable();
            $table->string('Update_Time', 20)->nullable();
            $table->tinyInteger('Pump_Status')->unsigned()->default(0);
            $table->decimal('Unit_Price', 10, 2)->default(0);
            $table->decimal('Current_Volume', 10, 2)->default(0);
            $table->decimal('Current_Amount', 10, 2)->default(0);
            $table->string('DSM_No',20)->nullable();            
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Pump_List');
    }
}
