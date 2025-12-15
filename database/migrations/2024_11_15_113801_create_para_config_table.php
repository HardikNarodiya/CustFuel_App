<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParaConfigTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Para_Config', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->nullable();
            $table->string('Site_Id')->nullable();
            $table->string('Module')->nullable();
            $table->string('Para_Text')->nullable();
            $table->string('Para_Value')->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->dateTime('Create_Date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Para_Config');
    }
}
