<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserAddPartretailpercentage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('tige_partretailpercentage')->after('barlettaretailengine_percentage')->default(0);
            $table->float('supra_partretailpercentage')->after('tige_partretailpercentage')->default(0);
            $table->float('moomba_partretailpercentage')->after('supra_partretailpercentage')->default(0);
            $table->float('atx_partretailpercentage')->after('moomba_partretailpercentage')->default(0);
            $table->float('indmar_partretailpercentage')->after('atx_partretailpercentage')->default(0);
            $table->float('barletta_partretailpercentage')->after('indmar_partretailpercentage')->default(0);
            $table->float('boatmate_partretailpercentage')->after('barletta_partretailpercentage')->default(0);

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
