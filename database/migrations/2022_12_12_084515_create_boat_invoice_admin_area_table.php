<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoatInvoiceAdminAreaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_invoice_admin_area', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->integer('user_id');
            $table->string('mfg_supplier_invoice')->nullable();
            $table->string('mfg_supplier_remittance_1')->nullable();
            $table->date('mfg_supplier_remittance')->nullable();
            $table->string('dealer_boat_invoice')->nullable();
            $table->string('dealer_remittance_1')->nullable();
            $table->date('dealer_remittance')->nullable();
            $table->string('sea_freight_invoice')->nullable();
            $table->string('sea_freight_remittance')->nullable();
            $table->date('sea_freight')->nullable();
            $table->date('shipping_history')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('boat_invoice_admin_area');
    }
}
