<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartCatalogDescriptionTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_catalog_description', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacturer_id');
            $table->integer('category_id');
            $table->integer('dc_part_id');
            $table->string('mfg_part');
            $table->string('part_description')->nullable();
            $table->boolean('superseded')->nullable();
            $table->string('note')->nullable();
            $table->string('uom')->nullable();
            $table->integer('qty')->nullable();
            $table->double('msrp')->nullable();
            $table->double('dealer_price')->nullable();
            $table->string('back_ordered')->nullable();
            $table->boolean('has_attachment')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
            $table->unique(['manufacturer_id', 'dc_part_id']);
            //$table->foreign('manufacturer_id')->references('id')->on('part_manufacturer')->onDelete('cascade');
            //$table->foreign('category_id')->references('id')->on('part_catalog_category')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::table('part_catalog_description', function (Blueprint $table) {
        //    $table->dropForeign('manufacturer_id');
        //    $table->dropForeign('category_id');
        //});
        Schema::dropIfExists('part_catalog_description');
    }
}
