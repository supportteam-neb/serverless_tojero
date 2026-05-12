<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentBoatIdToWarrantyProductMapTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_product_map', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_boat_id')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_product_map', function (Blueprint $table) {
            $table->dropColumn('parent_boat_id');
        });
    }
}
