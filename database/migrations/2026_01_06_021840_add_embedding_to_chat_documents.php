<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmbeddingToChatDocuments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('chat_documents', function (Blueprint $table) {
            $table->json('embedding')->nullable();
        });
    }

    public function down()
    {
        Schema::table('chat_documents', function (Blueprint $table) {
            $table->dropColumn('embedding');
        });
    }

}
