<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBoatModulesAddPhoneCompany extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boat_modules', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('boat_logo');
            $table->string('company')->nullable()->after('phone');
            $table->string('address')->nullable()->after('company');
            $table->string('abn')->nullable()->after('address');
            $table->string('account_name')->nullable()->after('abn');
            $table->string('bank')->nullable()->after('account_name');
            $table->string('bsb')->nullable()->after('bank');
            $table->string('account')->nullable()->after('bsb');
            $table->string('beneficiary')->nullable()->after('account');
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
