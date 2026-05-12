<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserAddHourRateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('tige_hourrate')->after('moomba_percentage')->default(0);
            $table->float('supra_hourrate')->after('tige_hourrate')->default(0);
            $table->float('moomba_hourrate')->after('supra_hourrate')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('tige_hourrate');
            $table->dropColumn('supra_hourrate');
            $table->dropColumn('moomba_hourrate');
        });
    }
}
