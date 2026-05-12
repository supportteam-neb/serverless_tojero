<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('boat_modules', function (Blueprint $table) {
            // Store multiple values (like ["engine_no", "hull_id"])
            $table->json('warranty_mapping')->nullable()->after('bankaccountaud_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_modules', function (Blueprint $table) {
            $table->dropColumn('warranty_mapping');
        });
    }
};
