<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBoatInvoiceAdminAreaChangeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_invoice_admin_area', function (Blueprint $table) {
            $table->string('custom_charges')->nullable()->after('shipping_history')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('custom_charges', function (Blueprint $table) {
            $table->dropColumn('custom_charges');
        });
    }
}
