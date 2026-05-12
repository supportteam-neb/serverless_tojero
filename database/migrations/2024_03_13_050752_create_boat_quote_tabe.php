<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoatQuoteTabe extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_quote', function (Blueprint $table) {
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
            $table->string('engine_no')->nullable();
            $table->string('hull_id')->nullable();
            $table->string('trailer_id')->nullable();
            $table->dateTime('ordered_by')->nullable();
            $table->dateTime('req_ship')->nullable();
            $table->dateTime('planned_pre_prod')->nullable();
            $table->dateTime('est_ship')->nullable();
            $table->string('mfg_no')->nullable();
            $table->date('date_delivered')->nullable();
            $table->integer('user_id');
            $table->integer('model_id');
            $table->string('po')->nullable();
            $table->float('total_amount')->nullable();
            $table->json('data');
            $table->boolean('status')->default(0);
            $table->tinyInteger('delete_status')->default(0);
            $table->integer('priority')->default(0);
            $table->float('market_price')->default(0);
            $table->mediumText('market_notes')->nullable();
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
        Schema::dropIfExists('boat_quote_tabe');
    }
}
