<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecordMappingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Record_Mapping', function (Blueprint $table) {
            $table->id();
            $table->string('Record_Type', 30)->nullable();
            $table->unsignedTinyInteger('Record_No')->default(0);
            $table->string('Record_Text', 50)->nullable();
            $table->string('Para2', 50)->nullable();
            $table->string('Para1', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Record_Mapping');
    }
}
