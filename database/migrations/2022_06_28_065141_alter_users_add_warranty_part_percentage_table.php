<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUsersAddWarrantyPartPercentageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('tige_warrantypartpercentage')->after('moomba_hourrate')->default(0);
            $table->float('supra_warrantypartpercentage')->after('tige_warrantypartpercentage')->default(0);
            $table->float('moomba_warrantypartpercentage')->after('supra_warrantypartpercentage')->default(0);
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
            $table->dropColumn('tige_warrantypartpercentage');
            $table->dropColumn('supra_warrantypartpercentage');
            $table->dropColumn('moomba_warrantypartpercentage');
        });
    }
}
