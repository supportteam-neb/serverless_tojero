<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPartManuYearCatDescRelationChangeUnique extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part_manu_year_cat_desc_relation', function (Blueprint $table) {

            $table->dropUnique(['model_id', 'part_desc_id']);
            $table->unique(['manufacture_id', 'year_id', 'model_id', 'part_desc_id'],'brand_year_model_part');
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
