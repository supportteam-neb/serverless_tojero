<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationAdminTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notification_admin', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('order_id'); //Eg:Boat order ID
            $table->boolean('status');
            $table->string('type'); //boat/order/part/customer/warranty
            $table->string('title');
            $table->string('extra')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notification_admin');
    }
}
