<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAddEstCompletionDateTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_order_schedule', function (Blueprint $table) {
            $table->dateTime('est_completion_date')->after('est_ship')->nullable();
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
            $table->dropColumn('est_completion_date');
        });
    }
}
