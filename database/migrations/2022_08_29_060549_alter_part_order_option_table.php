<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPartOrderOptionTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part_order_option', function (Blueprint $table) {
            $table->integer('year_id')->change()->nullable();
            $table->integer('model_id')->change()->nullable();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('part_order_option', function (Blueprint $table) {
            $table->dropColumn('year_id');
            $table->dropColumn('model_id');
        });
    }
}
