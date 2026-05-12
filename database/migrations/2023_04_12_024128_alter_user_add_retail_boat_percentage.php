<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserAddRetailBoatPercentage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('tigeretail_percentage')->after('delete_status')->default(0);
            $table->float('supraretail_percentage')->after('tigeretail_percentage')->default(0);
            $table->float('moombaretail_percentage')->after('supraretail_percentage')->default(0);
            $table->float('atxretail_percentage')->after('moombaretail_percentage')->default(0);
            $table->float('barlettaretail_percentage')->after('atxretail_percentage')->default(0);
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
            $table->dropColumn('tigeretail_percentage');
            $table->dropColumn('supraretail_percentage');
            $table->dropColumn('moombaretail_percentage');
            $table->dropColumn('atxretail_percentage');
            $table->dropColumn('barlettaretail_percentage');
        });
    }
}
