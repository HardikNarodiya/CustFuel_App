<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Site_List', function (Blueprint $table) {
            $table->id();
            $table->string('Site_Id', 50)->unique();
            $table->string('Site_Name', 80)->nullable();
            $table->string('Site_Type', 15)->nullable();
            $table->string('Dealer_Name', 30)->nullable();
            $table->string('Address1', 50)->nullable();
            $table->string('Address2', 50)->nullable();
            $table->string('Address3', 50)->nullable();
            $table->string('City', 50)->nullable();
            $table->string('Pincode', 50)->nullable();
            $table->string('Mobile_No', 20)->nullable();
            $table->string('Contact', 20)->nullable();
            $table->string('Email', 50)->nullable();
            $table->string('Ip_Address', 18)->nullable();
            $table->string('SAP_Code', 50)->nullable();
            $table->string('Depo_No', 50)->unique();
            $table->string('TCFA_Code', 50)->nullable();
            $table->tinyInteger('Country_Id')->unsigned()->index()->nullable();
            $table->foreign('Country_Id')->references('id')->on('Country_List');
            $table->string('Country', 30)->nullable();
            $table->unsignedTinyInteger('Zone_Id')->index()->nullable();
            $table->foreign('Zone_Id')->references('id')->on('Zone_List')->onDelete('cascade');
            $table->string('Zone', 30)->nullable();
            $table->string('Region_Code', 30)->nullable();
            $table->string('Region', 30)->nullable();
            $table->unsignedSmallInteger('State_Id')->index()->nullable();
            $table->foreign('State_Id')->references('id')->on('State_List')->onDelete('cascade');
            $table->string('State', 30)->nullable();
            $table->unsignedSmallInteger('District_Id')->index()->nullable();
            $table->foreign('District_Id')->references('id')->on('District_List')->onDelete('cascade');
            $table->string('District', 30)->nullable();
            $table->unsignedSmallInteger('Division_Id')->index()->nullable();
            $table->foreign('Division_Id')->references('id')->on('Division_List')->onDelete('cascade');
            $table->string('Division', 30)->nullable();
            $table->unsignedTinyInteger('FCS_Update')->default(0);
            $table->unsignedTinyInteger('Send_Config')->default(0);
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->string('Version', 50)->nullable();
            $table->string('FCC_Version', 50)->nullable();
            $table->string('COD_Time', 50)->nullable();
            $table->string('COD_Status', 50)->nullable();
            $table->string('CODUpdate_By', 50)->nullable();
            $table->dateTime('CODUpdate_Date')->nullable();
            $table->decimal('Latitude', 11, 8)->nullable();
            $table->decimal('Longitude', 10, 8)->nullable();
            $table->string('GSTTIN_No', 50)->nullable();
            $table->string('EOD_Time', 10)->nullable();
            $table->string('Sales_Area', 50)->nullable();
            $table->string('Support_Contact', 50)->nullable();
            $table->string('Support_Email', 50)->nullable();
            $table->unsignedTinyInteger('Is_Active')->default(1);
        });
    }

    /**
     * Reverse the migrations. 
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Site_List');
    }
}
