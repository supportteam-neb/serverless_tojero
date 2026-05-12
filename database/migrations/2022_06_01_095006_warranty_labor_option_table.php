<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WarrantyLaborOptionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_labor_option', function (Blueprint $table) {
            $table->increments('id')->autoIncrement();
            $table->integer('mfg');
            $table->integer('group');
            $table->string('labor_item');
            $table->string('hours')->nullable();
            $table->string('flatfee')->nullable();
            $table->timestamps();
            $table->unique(['group', 'labor_item']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('warranty_labor_option');
    }
}
