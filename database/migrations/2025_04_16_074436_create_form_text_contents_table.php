<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormTextContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('form_text_contents')) {
            Schema::create('form_text_contents', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique(); // e.g., header_dealer_principal
                $table->text('content')->nullable(); // Editable content
                $table->timestamps();
            });
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('form_text_contents');
    }
}
