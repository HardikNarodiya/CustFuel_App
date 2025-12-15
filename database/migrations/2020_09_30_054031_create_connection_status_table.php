<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConnectionStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ConnectionStatus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id',30)->nullable();
            $table->unsignedTinyInteger('Status')->default(0);
            $table->dateTime('lastConnection')->nullable();
            $table->jsonb('Device_Status')->nullable();
            $table->string('Ip_Address',50)->nullable();
            $table->dateTime('Eod_Date1')->nullable();
            $table->dateTime('Eod_Date2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ConnectionStatus');
    }
}
