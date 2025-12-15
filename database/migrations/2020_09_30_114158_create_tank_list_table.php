<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTankListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Tank_List', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Site_Id', 50)->nullable();
            $table->unsignedTinyInteger('Tank_No');
            $table->unsignedTinyInteger('Product_No')->default(0);
            $table->decimal('Capacity', 10, 2)->default(0);
            $table->decimal('Height', 10, 2)->default(0);
            $table->decimal('Overflow_Capacity', 10, 2)->default(0);
            $table->string('Gauge_Id', 50)->nullable();
            $table->decimal('Min_Capacity', 10, 2)->default(0);
            $table->decimal('Max_Capacity', 10, 2)->default(0);
            $table->decimal('Water', 10, 2)->default(0);
            $table->decimal('Suncation', 10, 2)->default(0);
            $table->decimal('Initial_Volume', 10, 2)->default(0);
            $table->unsignedTinyInteger('FCS_Update')->default(0);
            $table->unsignedTinyInteger('Send_Config')->default(0);
            $table->unsignedTinyInteger('Density_Float')->default(0);
            $table->unsignedTinyInteger('Water_Float')->default(0);
            $table->string('Probe_Address', 50)->nullable();
            $table->unsignedTinyInteger('Probe_Type')->default(0);
            $table->decimal('Probe_Offset', 5, 2)->default(0);
            $table->decimal('Water_Offset', 5, 2)->default(0);
            $table->decimal('Tank_Dia', 10, 2)->default(0);
            $table->unsignedSmallInteger('Delivery_Delay')->default(0);
            $table->decimal('High_Water', 10, 2)->default(0);
            $table->decimal('Low_Product', 10, 2)->nullable();
            $table->decimal('High_Volume', 10, 2)->default(0);
            $table->unsignedInteger('Tank_Status')->default(0);
            $table->unsignedTinyInteger('IsWater_Float')->default(0);
            $table->unsignedTinyInteger('Enable')->default(0);
            $table->softDeletes();
            $table->unique(['Sid', 'Tank_No'], 'tank_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Tank_List');
    }
}
