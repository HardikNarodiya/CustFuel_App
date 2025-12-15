<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateVehicleDetailsTableAddNewColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Vehicle_Details', function (Blueprint $table) {
            $table->decimal('Capacity', 8, 2)->default(0);
            $table->decimal('Asset_latitude', 11, 8)->nullable();
            $table->decimal('Asset_longitude', 11, 8)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Vehicle_Details', function (Blueprint $table) {
            //
        });
    }
}
