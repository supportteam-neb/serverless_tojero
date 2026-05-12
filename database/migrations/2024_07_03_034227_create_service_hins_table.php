<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceHinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_hins', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->integer('service_id');
            $table->integer('user_id');
            $table->string('hull_id');
            $table->string('manufacturer')->nullable();
            $table->string('year')->nullable();
            $table->string('model')->nullable();
            $table->string('dealer')->nullable();
            $table->string('customer')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('product_status')->nullable();
            $table->string('delivered_startdate')->nullable();
            $table->date('completed_date')->nullable();
            $table->integer('warranty_id')->nullable();
            $table->string('owned_date')->nullable();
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
        Schema::dropIfExists('service_hins');
    }
}
