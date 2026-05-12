<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PartModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_models', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacture_id');
            $table->integer('year_id');
            $table->string('name');
            $table->timestamps();
            $table->unique(['year_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('part_models');
    }
}
