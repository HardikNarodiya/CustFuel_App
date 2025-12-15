<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePageListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Page_List', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Permission_Name', 30);
            $table->string('Path_Name', 50);
            $table->string('Menu_Name', 50);
            $table->string('Page_Description', 100)->nullable();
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
        Schema::dropIfExists('Page_List');
    }
}
