<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTankchartTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Tank_Chart', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->unsignedBigInteger('Tank_No');
            $table->unsignedBigInteger('Tank_Height')->default(0);
            $table->decimal('Tank_Volume', 10, 2)->default(0);
            $table->jsonb('Tank_Chart',)->nullable();
            $table->unsignedTinyInteger('Flag')->default(0);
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
        Schema::dropIfExists('Tank_Chart');
    }
}
