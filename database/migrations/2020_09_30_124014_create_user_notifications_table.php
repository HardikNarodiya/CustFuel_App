<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('UserNotifications', function (Blueprint $table) {
            $table->id();
            $table->string('UID', 200)->nullable();
            $table->unsignedBigInteger('Notification_Id')->default(0);
            $table->unsignedTinyInteger('Status')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('UserNotifications');
    }
}
