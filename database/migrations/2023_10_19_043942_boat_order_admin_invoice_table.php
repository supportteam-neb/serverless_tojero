<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BoatOrderAdminInvoiceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_order_admin_invoice', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->integer('invoice_id');
            $table->integer('user_id');
            $table->string('invoice_category');
            $table->dateTime('invoice_date');
            $table->string('invoice_amount');
            $table->string('invoice_currency');
            $table->string('invoice_supplier_name');
            $table->dateTime('invoice_remittance_date')->nullable();
            $table->string('invoice_remittance_reference')->nullable();
            $table->string('invoice_remittance_bankaccount')->nullable();
            $table->string('invoice_doc_original');
            $table->string('invoice_doc');
            $table->timestamps();
            //$table->unique(["order_id", "user_id"], 'order_user_unique');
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
