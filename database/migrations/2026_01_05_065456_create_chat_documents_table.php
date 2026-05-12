<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChatDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('chat_documents', function (Blueprint $table) {
            $table->id();

            // Organization / tenant
            $table->string('organization_key')->index();

            // File info
            $table->text('source');      // PDF name or S3 path
            $table->longText('content');   // Extracted PDF text

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chat_documents');
    }
}
