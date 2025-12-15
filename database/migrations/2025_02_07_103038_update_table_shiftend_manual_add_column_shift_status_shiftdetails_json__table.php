<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateTableShiftendManualAddColumnShiftStatusShiftdetailsJsonTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ShiftEnd_Manual', function (Blueprint $table) {
            $table->unsignedTinyInteger('ShiftStatus')->default(0); // it indicates that Final status of Shift (Close or Open)
            $table->jsonb('Shift_Json')->default(DB::raw("'[{}]'::jsonb"));//where we can store details of shift such as (pump,tank,credit,card,cash,offloading,balancing)
            $table->jsonb('ExtraJson')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ShiftEnd_Manual', function (Blueprint $table) {
            //
        });
    }
}
