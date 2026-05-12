<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BoatChildModelsOptionsSpecificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_child_models_options_specifications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('child_model_options_id')->unsigned();
            $table->string('description')->nullable();
            $table->string('take_percent')->nullable();
            $table->string('dealer_cost')->nullable();
            $table->string('retail_price')->nullable();
            $table->string('part_number')->nullable();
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
        Schema::drop('boat_child_models_options_specifications');
    }
}
