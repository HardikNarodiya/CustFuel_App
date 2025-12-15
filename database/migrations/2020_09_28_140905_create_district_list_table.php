<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDistrictListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('District_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('Division_Id')->index();
            $table->foreign('Division_Id')->references('id')->on('Division_List')->onDelete('cascade');
            $table->string('District_Name', 50)->nullable();
            $table->string('District_Code', 50)->nullable();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('District_List');
    }
}
