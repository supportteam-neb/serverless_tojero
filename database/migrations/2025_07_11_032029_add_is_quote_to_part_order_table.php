<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsQuoteToPartOrderTable extends Migration
{
    public function up()
    {
        Schema::table('part_order', function (Blueprint $table) {
            $table->tinyInteger('is_quote')->default(0)->after('delete_status')->comment('0 = Order, 1 = Quote');
        });
    }

    public function down()
    {
        Schema::table('part_order', function (Blueprint $table) {
            $table->dropColumn('is_quote');
        });
    }
}

