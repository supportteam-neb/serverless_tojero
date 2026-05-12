<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddShipPreferenceToPartOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part_order', function (Blueprint $table) {
            $table->tinyInteger('ship_preference')
                  ->default(0)
                  ->comment('0 = Not selected, 1 = Ship all parts together, 2 = Ship parts in stock now and accept backorders')
                  ->after('req_ship_method');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('part_order', function (Blueprint $table) {
            //
        });
    }
}
