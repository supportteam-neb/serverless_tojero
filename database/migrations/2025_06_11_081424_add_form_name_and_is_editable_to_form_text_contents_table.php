<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFormNameAndIsEditableToFormTextContentsTable extends Migration
{
    public function up()
    {
        Schema::table('form_text_contents', function (Blueprint $table) {
         if (!Schema::hasColumn('form_text_contents', 'form_name')) {
            $table->string('form_name')->default('default')->after('id');
            }
             if (!Schema::hasColumn('form_text_contents', 'is_editable')) {
            $table->boolean('is_editable')->default(0)->after('content');
            }
        });
    }

    public function down()
    {
        Schema::table('form_text_contents', function (Blueprint $table) {
            $table->dropColumn(['form_name', 'is_editable']);
        });
    }
}
