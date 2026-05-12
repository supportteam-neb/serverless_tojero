<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartCatalogCategoryTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_catalog_category', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('model_id');
           // $table->integer('year_id');
            //$table->integer('model_id');
            $table->string('category');
            $table->timestamps();
            $table->unique(['model_id', 'category']);
            //$table->foreign('manufacturer_id')->references('id')->on('part_manufacturer')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::table('part_catalog_category', function (Blueprint $table) {
        //   $table->dropForeign('manufacturer_id');
        //});
        Schema::dropIfExists('part_catalog_category');
    }
}
