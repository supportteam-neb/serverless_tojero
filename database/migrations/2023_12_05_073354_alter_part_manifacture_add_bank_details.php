<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPartManifactureAddBankDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part_manufacturer', function (Blueprint $table) {
            $table->string('fullcompany')->nullable()->after('part_logo');
            $table->string('phone')->nullable()->after('fullcompany');
            $table->string('company')->nullable()->after('phone');
            $table->string('address')->nullable()->after('company');
            $table->string('abn')->nullable()->after('address');
            $table->string('account_name')->nullable()->after('abn');
            $table->string('bank')->nullable()->after('account_name');
            $table->string('swift_code')->nullable()->after('bank');
            $table->string('bsb')->nullable()->after('swift_code');
            $table->string('account')->nullable()->after('bsb');
            $table->string('beneficiary')->nullable()->after('account');
            $table->string('account_name_aud')->nullable()->after('beneficiary');
            $table->string('bank_aud')->nullable()->after('account_name_aud');
            $table->string('account_aud')->nullable()->after('bank_aud');
            $table->string('beneficiary_aud')->nullable()->after('account_aud');
            $table->string('bank_address')->nullable()->after('beneficiary_aud');
            $table->string('bank_aba_routing')->nullable()->after('bank_address');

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
