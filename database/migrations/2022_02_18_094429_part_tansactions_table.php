<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PartTansactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('transaction_id');
            $table->integer('invoice_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->float('amount');
            $table->float('transaction_fees')->nullable();
            $table->string('payment_method')->nullable();
            $table->date('date_added')->nullable();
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
        Schema::drop('part_transactions');
    }
}
