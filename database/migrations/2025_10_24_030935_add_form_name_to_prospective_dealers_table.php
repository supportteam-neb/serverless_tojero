<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFormNameToProspectiveDealersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prospective_dealers', function (Blueprint $table) {
            $table->string('form_name')->nullable()->after('other_namepersonnel');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prospective_dealers', function (Blueprint $table) {
            $table->dropColumn('form_name');
        });
    }
}
