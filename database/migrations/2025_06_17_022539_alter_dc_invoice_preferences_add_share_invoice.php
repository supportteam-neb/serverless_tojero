<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterDcInvoicePreferencesAddShareInvoice extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dc_invoice_preferences', function (Blueprint $table) {
            $table->boolean('share_dc')->default(0)->after('preferences');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dc_invoice_preferences', function (Blueprint $table) {
            $table->dropColumn('share_dc');
        });
    }
}
