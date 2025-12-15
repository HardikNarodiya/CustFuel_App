<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRouteMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Route_Master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->string('Route_Id', 50);
            $table->string('Depo_No', 50)->nullable();
            $table->decimal('Route_Km', 10, 2)->default(0);
            $table->string('Route_Name', 50)->nullable();
            $table->string('Route_Para1', 50)->nullable();
            $table->string('Route_Para2', 50)->nullable();
            $table->string('Route_Para3', 50)->nullable();
            $table->string('Created_By', 50)->nullable();
            $table->dateTime('Created_Date')->nullable();
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
            $table->unsignedTinyInteger('Flag')->default(0);
            $table->unique(['Sid', 'Route_Id'], 'route_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Route_Master');
    }
}
