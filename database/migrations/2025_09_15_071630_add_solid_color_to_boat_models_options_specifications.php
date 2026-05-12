<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSolidColorToBoatModelsOptionsSpecifications extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_models_options_specifications', function (Blueprint $table) {
            $table->string('solid_color', 255)->nullable()->after('flag');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boat_models_options_specifications', function (Blueprint $table) {
            $table->dropColumn('solid_color');
        });
    }
}
