<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBoatOrderFor3Columns extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_order', function (Blueprint $table) {
            $table->string('trailer_id')->nullable()->after('unique_id');
            $table->string('hull_id')->nullable()->after('unique_id');
            $table->integer('engine_no')->nullable()->after('unique_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boat_order', function (Blueprint $table) {
            $table->dropColumn('trailer_id');
            $table->dropColumn('hull_id');
            $table->dropColumn('engine_no');
        });
    }
}
