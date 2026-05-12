<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartOrderTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_order', function (Blueprint $table) {
            $table->id('order_id');
            $table->integer('user_id');
            $table->integer('manufacturer_id');
            $table->string('mfg_status');//status
            $table->string('mfg_order')->nullable();
            $table->string('dc_order')->nullable();
            $table->string('dir_order')->nullable();
            $table->string('manufacturer_name');//Mfg
            //Desc
            $table->integer('year')->nullable();
            $table->string('model')->nullable();
            $table->string('product');//year+modal
            $table->string('unique_id')->nullable();
            $table->string('oem_unique_id');
            $table->double('total');
            $table->double('fulfilled');
            $table->dateTime('first_submitted');
            $table->dateTime('last_submitted');
            //$table->dateTime('completed');
            $table->integer('req_ship_method')->default(0);
            $table->json('data');
            $table->string('description');
            $table->integer('shipping')->default(0);
            $table->boolean('status');
            $table->boolean('delete_status');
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
        Schema::dropIfExists('part_order');
    }
}
