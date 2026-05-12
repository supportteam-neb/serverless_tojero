<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAddPartPercentageForUsersTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('tige_percentage')->after('percentage');
            $table->float('supra_percentage')->after('tige_percentage');
            $table->float('moomba_percentage')->after('supra_percentage');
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
            $table->dropColumn('tige_percentage');
            $table->dropColumn('supra_percentage');
            $table->dropColumn('moomba_percentage');
        });
    }
}
