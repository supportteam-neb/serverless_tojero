<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddSearchTextToChatDocuments extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('chat_documents', function (Blueprint $table) {

            // Normalized text used ONLY for search
            if (!Schema::hasColumn('chat_documents', 'search_text')) {
                $table->longText('search_text')->nullable()
                      ->after('content');
            }
        });

        // FULLTEXT index (MySQL / MariaDB only)
        DB::statement(
            'ALTER TABLE chat_documents ADD FULLTEXT search_text_fulltext (search_text)'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Drop FULLTEXT first
        DB::statement(
            'ALTER TABLE chat_documents DROP INDEX search_text_fulltext'
        );

        Schema::table('chat_documents', function (Blueprint $table) {
            if (Schema::hasColumn('chat_documents', 'search_text')) {
                $table->dropColumn('search_text');
            }
        });
    }
}
