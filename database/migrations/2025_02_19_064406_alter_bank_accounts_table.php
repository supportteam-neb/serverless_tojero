<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('bankaccounts', function (Blueprint $table) {
            if (!Schema::hasColumn('bankaccounts', 'account_name_usd')) {
                $table->string('account_name_usd')->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('bankaccounts', 'bank')) {
                $table->string('bank')->nullable()->after('account_name_usd');
            }
            if (!Schema::hasColumn('bankaccounts', 'swift_code')) {
                $table->string('swift_code')->nullable()->after('bank');
            }
            if (!Schema::hasColumn('bankaccounts', 'bsb')) {
                $table->string('bsb')->nullable()->after('swift_code');
            }
            if (!Schema::hasColumn('bankaccounts', 'account')) {
                $table->string('account')->nullable()->after('bsb');
            }
            if (!Schema::hasColumn('bankaccounts', 'beneficiary')) {
                $table->string('beneficiary')->nullable()->after('account');
            }
            if (!Schema::hasColumn('bankaccounts', 'bank_address')) {
                $table->string('bank_address')->nullable()->after('beneficiary');
            }
            if (!Schema::hasColumn('bankaccounts', 'account_name_aud')) {
                $table->string('account_name_aud')->nullable()->after('bank_address');
            }
            if (!Schema::hasColumn('bankaccounts', 'bank_aud')) {
                $table->string('bank_aud')->nullable()->after('account_name_aud');
            }
            if (!Schema::hasColumn('bankaccounts', 'account_aud')) {
                $table->string('account_aud')->nullable()->after('bank_aud');
            }
            if (!Schema::hasColumn('bankaccounts', 'beneficiary_aud')) {
                $table->string('beneficiary_aud')->nullable()->after('account_aud');
            }
            if (!Schema::hasColumn('bankaccounts', 'bank_aba_routing')) {
                $table->string('bank_aba_routing')->nullable()->after('beneficiary_aud');
            }
        });
    }

    public function down()
    {
        Schema::table('bankaccounts', function (Blueprint $table) {
            $columns = [
                'account_name_usd', 'bank', 'swift_code', 'bsb', 'account',
                'beneficiary', 'bank_address', 'account_name_aud', 'bank_aud',
                'account_aud', 'beneficiary_aud', 'bank_aba_routing'
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('bankaccounts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

