<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDuTypeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DU_Type', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedTinyInteger('Dispenser_Id');
            $table->string('Dispenser_Type', 30);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DU_Type');
    }
}
