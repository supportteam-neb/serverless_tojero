<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBoatChildModelsOptionsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_child_models_options', function (Blueprint $table) {
            $table->boolean('view')->after('ordering')->default(true);
            $table->boolean('flag')->after('view');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boat_child_models_options', function (Blueprint $table) {
            $table->dropColumn('view');
            $table->dropColumn('flag');
        });
    }
}
