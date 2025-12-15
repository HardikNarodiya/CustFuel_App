<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlarmListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Alarm_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->bigInteger('Alarm_Id');
            $table->string('Site_Id', 30)->nullable();
            $table->dateTime('Date')->nullable();
            $table->string('Discription', 200)->nullable();
            $table->string('Type', 50)->nullable();
            $table->jsonb('Parameter')->nullable();      //  store in key value pair -json
            $table->unsignedTinyInteger('Bit_System')->default(0);
            $table->unsignedTinyInteger('Is_Clear')->default(0);
            $table->dateTime('Clear_Time')->nullable();
            $table->string('ACK_By', 50)->nullable();
            $table->dateTime('ACK_Time')->nullable();
            $table->unsignedTinyInteger('Is_Ack')->nullable();
            $table->string('Priority', 50)->nullable();
            $table->unsignedTinyInteger('UID')->nullable();
            $table->unsignedTinyInteger('DeviceId')->nullable();
            $table->string('DeviceType', 30)->nullable();
            $table->string('Device', 50)->nullable();
            $table->unsignedTinyInteger('Alarm_Enable')->default(1);
            $table->unsignedTinyInteger('Action')->default(0);
            $table->decimal('Alarm_Value')->default(0);
            $table->dateTime('ReceivedDate')->nullable();
            $table->dateTime('SummaryDate')->nullable();
            $table->unique(['Sid', 'Alarm_Id'], 'alarm_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Alarm_List');
    }
}
