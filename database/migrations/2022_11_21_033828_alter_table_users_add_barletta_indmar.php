<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUsersAddBarlettaIndmar extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            $table->float('barlettaboat_percentage')->after('atxboat_percentage')->default(0);
            $table->float('barletta_percentage')->after('atx_percentage')->default(0);
            $table->float('indmar_percentage')->after('barletta_percentage')->default(0);
            $table->float('barletta_warrantypartpercentage')->after('atx_warrantypartpercentage')->default(0);

            $table->float('barletta_hourrate')->after('atx_hourrate')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
