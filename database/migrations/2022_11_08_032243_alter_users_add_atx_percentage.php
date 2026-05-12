<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUsersAddAtxPercentage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('atx_warrantypartpercentage')->after('moomba_warrantypartpercentage')->default(0);
            $table->float('atx_percentage')->after('moomba_percentage')->default(0);
            $table->float('atx_hourrate')->after('moomba_hourrate')->default(0);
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
            $table->dropColumn('atx_warrantypartpercentage');
            $table->dropColumn('atx_percentage');
            $table->dropColumn('atx_hourrate');
        });
    }
}
