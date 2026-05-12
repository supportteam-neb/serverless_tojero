<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPartManufacturerAddBankaccountId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part_manufacturer', function (Blueprint $table) {
         if (!Schema::hasColumn('part_manufacturer', 'bankaccount_id')) {
            $table->integer('bankaccount_id')->after('xero_id')->nullable();
            }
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
