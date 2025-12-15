<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDivisionListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Division_List', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('State_Id')->unsigned()->index();
            $table->foreign('State_Id')->references('id')->on('State_List')->onDelete('cascade');
            $table->string('Division_Name')->nullable();
            $table->string('Division_Code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Division_List');
    }
}
