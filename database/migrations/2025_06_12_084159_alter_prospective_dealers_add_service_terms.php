<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProspectiveDealersAddServiceTerms extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prospective_dealers', function (Blueprint $table) {

            $table->longText('read_product_service')->after('other_namepersonnel')->nullable();
            $table->longText('terms_condition')->after('read_product_service')->nullable();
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
