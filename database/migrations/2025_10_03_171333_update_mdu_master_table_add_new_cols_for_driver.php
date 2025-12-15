<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMduMasterTableAddNewColsForDriver extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Mdu_Master', function (Blueprint $table) {
            $table->string('DName', 50)->nullable()->comment('Store Driver name');
            $table->string('DMobileNo', 50)->nullable()->comment('Store Driver Mob_no');
            $table->string('DEmail', 50)->nullable()->comment('Store Driver Email');
            $table->Integer('DOTP')->nullable()->comment('Store OTP For Driver');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Mdu_Master', function (Blueprint $table) {
            //
        });
    }
}
