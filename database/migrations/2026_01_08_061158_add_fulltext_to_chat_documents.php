<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL FULLTEXT (content only)
        DB::statement(
            'ALTER TABLE chat_documents ADD FULLTEXT INDEX ft_content (content)'
        );
    }

    public function down(): void
    {
        DB::statement(
            'ALTER TABLE chat_documents DROP INDEX ft_content'
        );
    }
};
