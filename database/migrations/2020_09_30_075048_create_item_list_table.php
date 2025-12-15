<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Item_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Global_Id');
            $table->string('Item_Name', 80)->nullable();
            $table->string('SAP_Code', 50)->nullable();
            $table->string('Loyalty_Code', 50)->nullable();
            $table->string('Long_Text', 100)->nullable();
            $table->string('Short_Text', 50)->nullable();
            $table->string('Unit', 15)->nullable();
            $table->string('Type', 20)->nullable();
            $table->decimal('Unit_Price1', 10, 2)->default(0);
            $table->decimal('Unit_Price2', 10, 2)->default(0);
            $table->string('Create_By',50)->nullable();
            $table->dateTime('Create_Date')->nullable();
            $table->string('Modified_By',50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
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
        Schema::dropIfExists('Item_List');
    }
}
