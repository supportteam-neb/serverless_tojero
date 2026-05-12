<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

// database/migrations/xxxx_xx_xx_create_statuses_table.php
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['product', 'parts', 'warranty', 'prospective']);
            $table->string('code');      // internal (never changes)
            $table->string('label');     // admin editable
            $table->boolean('is_active')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['type', 'code']);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statuses');
    }
}
