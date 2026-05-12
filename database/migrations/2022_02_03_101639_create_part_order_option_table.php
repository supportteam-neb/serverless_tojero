<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartOrderOptionTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_order_option', function (Blueprint $table) {
            $table->id();
            $table->integer('part_id');
            $table->integer('user_id');
            $table->integer('manufacturer_id');
            $table->integer('year_id');
            $table->integer('model_id');
            $table->integer('part_option_id');
           // $table->string('part_description');
            //$table->string('mfg_part');
            $table->integer('qty');
            $table->string('qty_ship');
            //$table->string('uom');
            //$table->string('note');
            $table->float('price');
            $table->string('shipping');
            $table->string('inv');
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
        Schema::dropIfExists('part_order_option');
    }
}
