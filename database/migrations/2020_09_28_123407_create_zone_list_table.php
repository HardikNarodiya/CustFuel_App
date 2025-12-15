<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateZoneListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Zone_List', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('Country_Id')->unsigned()->index();
            $table->foreign('Country_Id')->references('id')->on('Country_List')->onDelete('cascade');
            $table->string('Zone_Name', 20)->nullable();
            $table->string('Zone_Code', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Zone_List');
    }
}
