<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 30)->nullable();
            $table->string('Inventory_Id', 50);
            $table->dateTime('Inventory_Date')->nullable();
            $table->unsignedTinyInteger('Tank_No')->default(0);
            $table->decimal('Volume', 10, 2)->default(0);
            $table->decimal('TCVolume', 10, 2)->default(0);
            $table->decimal('Ullage', 10, 2)->default(0);
            $table->decimal('Height', 10, 2)->default(0);
            $table->decimal('Temperature', 10, 2)->default(0);
            $table->decimal('Water', 10, 2)->default(0);
            $table->decimal('Water_Height', 10, 2)->default(0);
            $table->unsignedTinyInteger('Tank_Status')->default(0);
            $table->unsignedTinyInteger('Density_Status')->nullable();
            $table->decimal('DensityActual', 10, 4)->default(0);
            $table->decimal('DensityAt15Deg', 10, 4)->default(0);
            $table->dateTime('Received_Date')->nullable();
            $table->unique(['Sid', 'Inventory_Id'], 'inventory_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Inventory');
    }
}
