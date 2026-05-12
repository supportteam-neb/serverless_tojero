<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoatInvoicesTabe extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quote_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('order_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->integer('amount');
            $table->float('original_amount');
            $table->date('due_at')->nullable();
            $table->date('paid_at')->nullable();
            $table->string('invoice_reference')->nullable();
            $table->double('exchange_rate',8,5)->nullable();
            $table->double('master_dealer_price',8,2)->nullable();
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
        Schema::dropIfExists('boat_invoices_tabe');
    }
}
