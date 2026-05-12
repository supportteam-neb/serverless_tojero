<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BoatOrderTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_order', function (Blueprint $table) {
            $table->increments('order_id');
            $table->string('dc_id')->nullable();
            $table->string('invoice')->nullable();
            $table->string('mfg_status')->nullable();
            $table->string('mfg')->nullable();
            $table->string('year')->nullable();
            $table->string('model')->nullable();
            $table->string('color')->nullable();
            $table->string('engine')->nullable();
            $table->string('unique_id')->nullable();
            $table->dateTime('ordered_by')->nullable();
            $table->dateTime('req_ship')->nullable();
            $table->dateTime('planned_pre_prod')->nullable();
            $table->dateTime('est_ship')->nullable();
            $table->integer('user_id');
            $table->integer('model_id');
            $table->float('total_amount')->nullable();
            $table->json('data');
            $table->boolean('status')->default(0);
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
