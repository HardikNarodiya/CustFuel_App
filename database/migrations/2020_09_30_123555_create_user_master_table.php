<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('User_Master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->string('First_Name', 50)->nullable();
            $table->string('Last_Name', 50)->nullable();
            $table->string('Login_Id', 50);
            $table->string('Password', 50)->nullable();
            $table->unsignedTinyInteger('Role_Id')->default(6);
            $table->string('User_Level', 50)->nullable();
            $table->string('Access', 100)->nullable();
            $table->string('Tag_Id', 50)->nullable();
            $table->string('Credit_Limit', 50)->nullable();
            $table->string('Current_Balance', 50)->nullable();
            $table->string('State', 50)->nullable();
            $table->string('Created_By', 50)->nullable();
            $table->dateTime('Created_Date')->nullable();
            $table->string('Updated_By', 50)->nullable();
            $table->dateTime('Updated_Date')->nullable();
            $table->unique(['Sid', 'Login_Id'], 'loginattendant_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('User_Master');
    }
}
