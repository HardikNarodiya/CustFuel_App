<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteAccessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Site_Access', function (Blueprint $table) {
            $table->unsignedBigInteger('User_Id');
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Site_Access');
    }
}
