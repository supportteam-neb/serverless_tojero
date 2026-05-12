<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class BoatModelsOptionsSpecifications extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_models_options_specifications', function (Blueprint $table) {
            $table->id();
            $table->integer('model_options_id');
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
        Schema::dropIfExists('boat_models_options_specifications');
    }
}
