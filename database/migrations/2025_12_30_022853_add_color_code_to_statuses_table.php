<?php

// 1️⃣ Migration – add `code` to statuses (if not exists or repurpose)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('statuses', function (Blueprint $table) {
            if (!Schema::hasColumn('statuses', 'color_code')) {
                $table->string('color_code', 20)->nullable()->after('label');
            }
        });
    }

    public function down()
    {
        Schema::table('statuses', function (Blueprint $table) {
            $table->dropColumn('color_code');
        });
    }
};

