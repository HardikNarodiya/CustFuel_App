<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Event_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id',30)->nullable();
            $table->bigInteger('Event_Id');
            $table->dateTime('Date')->nullable();
            $table->string('Event_Type', 50)->nullable();
            $table->unsignedTinyInteger('Device_Id')->nullable();
            $table->string('Device_Type', 30)->nullable();
            $table->string('Discription', 200)->nullable();
            $table->unique(['Sid', 'Event_Id'], 'event_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Event_List');
    }
}
