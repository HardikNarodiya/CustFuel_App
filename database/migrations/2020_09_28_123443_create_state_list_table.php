<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStateListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('State_List', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('Zone_Id')->unsigned()->index();
            $table->foreign('Zone_Id')->references('id')->on('Zone_List')->onDelete('cascade');
            $table->string('State_Name', 50)->nullable();
            $table->string('State_Code', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('State_List');
    }
}
