<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WarrantyLaborGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_labor_group', function (Blueprint $table) {
            $table->increments('id')->autoIncrement();
            $table->integer('mfg');
            $table->string('group')->nullable();
            $table->timestamps();
            $table->unique(['mfg', 'group']);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        Schema::dropIfExists('warranty_labor_group');

    }
}
