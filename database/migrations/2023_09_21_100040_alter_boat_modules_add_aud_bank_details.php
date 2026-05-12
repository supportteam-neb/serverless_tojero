<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBoatModulesAddAudBankDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_modules', function (Blueprint $table) {

            $table->string('account_name_aud')->nullable()->after('beneficiary');
            $table->string('bank_aud')->nullable()->after('account_name_aud');
            $table->string('account_aud')->nullable()->after('bank_aud');
            $table->string('beneficiary_aud')->nullable()->after('account_aud');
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
