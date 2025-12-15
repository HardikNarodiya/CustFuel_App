<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserRoleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // HOS WEB ROLE -
        Schema::create('User_Role', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('Role_Id')->default(0);
            $table->string('Role_Name', 50)->nullable();
            $table->string('Discription', 50)->nullable();
            $table->string('Page_Access')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('User_Role');
    }
}
