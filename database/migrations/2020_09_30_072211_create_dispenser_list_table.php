<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDispenserListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Dispenser_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->unsignedTinyInteger('DU_No');
            $table->string('Model_No', 50)->nullable();
            $table->unsignedTinyInteger('DU_Make');
            $table->string('Site_Id', 50)->nullable();
            $table->string('DU_Serial_No', 50)->nullable();
            $table->unsignedTinyInteger('Status')->default(0);
            $table->unsignedTinyInteger('Power_Id')->default(0);
            $table->unsignedTinyInteger('Power_Status')->default(0);
            $table->dateTime('Power_Time')->nullable();
            $table->unsignedTinyInteger('FCS_Update')->default(0);
            $table->unsignedTinyInteger('Send_Config')->default(0);
            $table->string('Comm_Type', 50)->nullable();
            $table->string('Gateway_Version', 50)->nullable();
            $table->string('Module_Address', 50)->nullable();
            $table->string('Module_Version', 50)->nullable();
            $table->unsignedTinyInteger('Module_Status')->default(0);
            $table->unsignedTinyInteger('OnWire')->default(0);
            $table->string('Para1', 50)->nullable();
            $table->string('Para2', 50)->nullable();
            $table->dateTime('Last_Stamping_Date')->nullable();
            $table->dateTime('Stamping_Due_Date')->nullable();
            $table->decimal('Stamping_Amount', 10, 2)->default(0);
            $table->unsignedTinyInteger('IsAdvanceSent')->default(0);
            $table->unsignedTinyInteger('IsROMMSRegistered')->default(0);
            $table->dateTime('Comm_DateTo_Metrology')->nullable();
            $table->string('Comm_LetterNo_Metrolory', 50)->nullable();
            $table->unsignedTinyInteger('AnnualStampingOrRestamping')->default(0);
            $table->dateTime('PESO_Expiry_Date')->nullable();
            $table->softDeletes();
            $table->unique(['Sid', 'DU_No'], 'du_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Dispenser_List');
    }
}
