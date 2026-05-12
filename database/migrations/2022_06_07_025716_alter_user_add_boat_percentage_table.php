<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserAddBoatPercentageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('tigeboat_percentage')->after('percentage')->default(0);
            $table->float('supraboat_percentage')->after('tigeboat_percentage')->default(0);
            $table->float('moombaboat_percentage')->after('supraboat_percentage')->default(0);
            $table->float('atxboat_percentage')->after('moombaboat_percentage')->default(0);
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
            $table->dropColumn('tigeboat_percentage');
            $table->dropColumn('supraboat_percentage');
            $table->dropColumn('moombaboat_percentage');
            $table->dropColumn('atxboat_percentage');
        });
    }
}
