<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditTrailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Audit_Trails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->nullable();
            // $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Audit_Id', 50)->nullable();
            $table->string('Site_Id', 50)->nullable();
            $table->string('Module', 50)->nullable();
            $table->string('Operation', 50)->nullable();
            $table->dateTime('Date_Time')->nullable();
            $table->string('Created_By', 50)->nullable();
            $table->string('Created_Date', 50)->nullable();
            $table->string('Old_Value', 50)->nullable();
            $table->string('New_Value', 50)->nullable();
            $table->string('Extra', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Audit_Trails');
    }
}
