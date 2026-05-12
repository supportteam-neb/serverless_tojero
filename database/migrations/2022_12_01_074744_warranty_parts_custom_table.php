<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WarrantyPartsCustomTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_parts_custom', function (Blueprint $table) {
            $table->id();
            $table->integer('part_id');
            $table->integer('warranty_id');
            $table->integer('manufacture_id');
            $table->integer('user_id');
            $table->integer('created_by');
            $table->integer('quantity');
            $table->boolean('do_not_ship')->default(0);
            $table->boolean('return')->default(0);
            $table->boolean('recieved')->default(0);
            $table->string('part_description')->nullable();
            $table->string('comments')->nullable();
            $table->double('unit_price')->nullable();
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
        Schema::dropIfExists('warranty_parts_custom');
    }
}
