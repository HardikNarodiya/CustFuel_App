<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStampingEventTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Stamping_Event', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->unsignedTinyInteger('DU_No');
            $table->unsignedTinyInteger('DU_Make');
            $table->string('Dispenser_Type', 30);
            $table->dateTime('Last_Stamping_Date')->nullable();
            $table->dateTime('Stamping_Due_Date')->nullable();
            $table->decimal('Stamping_Amount', 10, 2)->default(0);
            $table->unsignedTinyInteger('IsAdvanceSent')->default(0);
            $table->unsignedTinyInteger('IsROMMSRegistered')->default(0);
            $table->dateTime('Comm_DateTo_Metrology')->nullable();
            $table->string('Comm_LetterNo_Metrolory', 50)->nullable();
            $table->unsignedTinyInteger('AnnualStampingOrRestamping')->default(0);
            $table->dateTime('PESO_Expiry_Date')->nullable();
            $table->dateTime('Updated_Date')->nullable();
            $table->string('Updated_By', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Stamping_Event');
    }
}
