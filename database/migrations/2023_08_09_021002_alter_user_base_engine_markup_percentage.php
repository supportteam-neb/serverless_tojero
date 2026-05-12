<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserBaseEngineMarkupPercentage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->float('tigeboatbase_percentage')->after('longitude')->default(0);
            $table->float('supraboatbase_percentage')->after('tigeboatbase_percentage')->default(0);
            $table->float('moombaboatbase_percentage')->after('supraboatbase_percentage')->default(0);
            $table->float('atxboatbase_percentage')->after('moombaboatbase_percentage')->default(0);
            $table->float('barlettaboatbase_percentage')->after('atxboatbase_percentage')->default(0);

            $table->float('tigeretailbase_percentage')->after('barlettaboatbase_percentage')->default(0);
            $table->float('supraretailbase_percentage')->after('tigeretailbase_percentage')->default(0);
            $table->float('moombaretailbase_percentage')->after('supraretailbase_percentage')->default(0);
            $table->float('atxretailbase_percentage')->after('moombaretailbase_percentage')->default(0);
            $table->float('barlettaretailbase_percentage')->after('atxretailbase_percentage')->default(0);


            $table->float('tigeboatengine_percentage')->after('barlettaretailbase_percentage')->default(0);
            $table->float('supraboatengine_percentage')->after('tigeboatengine_percentage')->default(0);
            $table->float('moombaboatengine_percentage')->after('supraboatengine_percentage')->default(0);
            $table->float('atxboatengine_percentage')->after('moombaboatengine_percentage')->default(0);
            $table->float('barlettaboatengine_percentage')->after('atxboatengine_percentage')->default(0);


            $table->float('tigeretailengine_percentage')->after('barlettaboatengine_percentage')->default(0);
            $table->float('supraretailengine_percentage')->after('tigeretailengine_percentage')->default(0);
            $table->float('moombaretailengine_percentage')->after('supraretailengine_percentage')->default(0);
            $table->float('atxretailengine_percentage')->after('moombaretailengine_percentage')->default(0);
            $table->float('barlettaretailengine_percentage')->after('atxretailengine_percentage')->default(0);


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
            $table->dropColumn('tigeboatbase_percentage');
            $table->dropColumn('supraboatbase_percentage');
            $table->dropColumn('moombaboatbase_percentage');
            $table->dropColumn('atxboatbase_percentage');
            $table->dropColumn('barlettaboatbase_percentage');

            $table->dropColumn('tigeretailbase_percentage');
            $table->dropColumn('supraretailbase_percentage');
            $table->dropColumn('moombaretailbase_percentage');
            $table->dropColumn('atxretailbase_percentage');
            $table->dropColumn('barlettaretailbase_percentage');

            $table->dropColumn('tigeboatengine_percentage');
            $table->dropColumn('supraboatengine_percentage');
            $table->dropColumn('moombaboatengine_percentage');
            $table->dropColumn('atxboatengine_percentage');
            $table->dropColumn('barlettaboatengine_percentage');

            $table->dropColumn('tigeretailengine_percentage');
            $table->dropColumn('supraretailengine_percentage');
            $table->dropColumn('moombaretailengine_percentage');
            $table->dropColumn('atxretailengine_percentage');
            $table->dropColumn('barlettaretailengine_percentage');
        });
    }
}
