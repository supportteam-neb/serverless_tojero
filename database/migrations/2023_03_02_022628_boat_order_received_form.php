<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BoatOrderReceivedForm extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_order_received_form', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('order_id');
            $table->string('dealership_name');
            $table->string('hull_sn')->nullable();
            $table->string('model_year');
            $table->string('boat_model');
            $table->date('today_date');
            $table->string('dealer_rep');
            $table->date('date_received_at_dealership');
            $table->string('damage_during_transit');
            $table->string('report_tige_logistics')->nullable();
            $table->string('describe_if_any')->nullable();
            $table->string('boat_shipped_without');
            $table->string('missing_parts')->nullable();
            $table->string('cosmetic_exterior');
            $table->string('cosmetic_interior');
            $table->string('component_discrepancies');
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
        Schema::dropIfExists('boat_order_received_form');
    }
}
