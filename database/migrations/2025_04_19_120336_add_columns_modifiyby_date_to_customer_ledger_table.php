<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsModifiybyDateToCustomerLedgerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Customer_Ledger', function (Blueprint $table) {
            $table->string('Modified_By', 50)->nullable();
            $table->dateTime('Modified_Date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Customer_Ledger', function (Blueprint $table) {
            //
        });
    }
}
