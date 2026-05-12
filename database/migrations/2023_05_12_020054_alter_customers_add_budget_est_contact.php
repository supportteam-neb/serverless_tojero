<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCustomersAddBudgetEstContact extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->float('price_from')->after('delete_status')->nullable();
            $table->float('price_to')->after('price_from')->nullable();
            $table->date('est_purchase_date')->after('price_to')->nullable();
            $table->date('next_contact_date')->after('est_purchase_date')->nullable();
            $table->string('status')->after('est_purchase_date')->nullable();
            $table->string('boat_type')->after('status')->nullable();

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
