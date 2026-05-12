<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PartsManufactureYearCategoryRelationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_manu_year_cat_desc_relation', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacture_id');
            $table->integer('year_id');
            $table->integer('model_id');
            $table->integer('category_id');
            $table->integer('part_desc_id');
            $table->timestamps();
            $table->unique(['model_id', 'part_desc_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('part_manu_year_cat_desc_relation');
    }
}
