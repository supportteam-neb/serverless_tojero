<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BoatOrderSchedule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_order_schedule', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('order_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->string('freight')->nullable();
            $table->string('freight_service')->nullable();
            $table->dateTime('req_ship')->nullable();
            $table->string('loading_port')->nullable();
            $table->string('discharge_port')->nullable();
            $table->dateTime('planned_pre_prod')->nullable();
            $table->dateTime('est_ship')->nullable();
            $table->string('vessel')->nullable();
            $table->dateTime('cutoff_date')->nullable();
            $table->dateTime('shipment_date')->nullable();
            $table->dateTime('arrival_date')->nullable();
            $table->string('bolnumber')->nullable();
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
        //
    }
}
