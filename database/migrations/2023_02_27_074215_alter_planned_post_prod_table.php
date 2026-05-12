<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPlannedPostProdTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_order_schedule', function (Blueprint $table) {
            $table->dateTime('planned_post_prod')->after('bolnumber')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boat_order_schedule', function (Blueprint $table) {
            $table->dropColumn('planned_post_prod');
        });
    }
}
