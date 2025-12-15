<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSyncRecordTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Sync_Record', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Sid')->index();
            $table->foreign('Sid')->references('id')->on('Site_List')->onDelete('cascade');
            $table->string('Source_SiteId', 30)->nullable();
            $table->unsignedTinyInteger('Record_Type')->default(0);  // 0 - Vehicle, 1 - Driver, 2- Transaction, 3 - Route, 4 - Depo
            $table->string('Record_Id', 50)->nullable();      // Vehicle_No for Vehicle, Driver_Id for Driver, Depo_No for Depo, Route_Id for Route and Transaction_Id for Transaction
            $table->string('Dest_SiteId', 30)->nullable();
            $table->unsignedTinyInteger('Sync')->default(0);
            $table->dateTime('ReceivedDate')->nullable();
            $table->unsignedTinyInteger('Op_Type')->default(0);     // 0 - insert/update, 1 - delete
            $table->string('Para1', 50)->nullable();
            $table->string('Para2', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Sync_Record');
    }
}
