<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WarrantyShippingCostTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_shipping_cost', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('warranty_id');
            $table->integer('created_by');
            $table->string('description');
            $table->double('cost');
            $table->integer('include_in_total')->default(0);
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
        Schema::dropIfExists('warranty_shipping_cost');
    }
}
