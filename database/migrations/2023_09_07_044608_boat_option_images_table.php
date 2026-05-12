<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BoatOptionImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_options_images', function (Blueprint $table) {
        $table->increments('id');
        $table->integer('option_id');
        $table->integer('created_by');
        $table->string('original_filename');
        $table->string('filename');
        $table->string('is_child')->default('N');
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
