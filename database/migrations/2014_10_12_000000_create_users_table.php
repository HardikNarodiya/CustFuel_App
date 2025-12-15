<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            // $table->id();
            // $table->string('name');
            // $table->string('email')->unique();
            // $table->timestamp('email_verified_at')->nullable();
            // $table->string('password');
            // $table->rememberToken();
            // $table->timestamps();
            // $table->softDeletes();

            $table->id();
            $table->string('Name', 50)->nullable();
            $table->string('Login_Id', 50)->unique();
            $table->string('password', 255);
            $table->unsignedTinyInteger('Role_Id')->index();
            $table->foreign('Role_Id')->references('id')->on('User_Role')->onDelete('cascade');
            $table->string('Access', 255)->nullable();
            $table->string('Email', 255)->nullable();
            $table->tinyInteger('User_Type')->default(0);
            $table->date('Create_Date')->nullable();
            $table->string('Create_By', 50)->nullable();
            $table->rememberToken();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
