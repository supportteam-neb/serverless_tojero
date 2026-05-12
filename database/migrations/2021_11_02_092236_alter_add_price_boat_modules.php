<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAddPriceBoatModules extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_models', function (Blueprint $table) {
            $table->float('dealer_price')->after('name')->nullable();
            $table->float('retail_price')->after('name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boat_models', function (Blueprint $table) {
            $table->dropColumn('dealer_price');
            $table->dropColumn('retail_price');
        });
    }
}
