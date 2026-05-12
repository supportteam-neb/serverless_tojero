<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAgreementHtmlToBoatOrderAgreementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_order_agreement', function (Blueprint $table) {
            // Add column to store the full rendered HTML of the agreement
            $table->longText('agreement_html')->nullable()->after('assigned_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boat_order_agreement', function (Blueprint $table) {
            //
        });
    }
}
