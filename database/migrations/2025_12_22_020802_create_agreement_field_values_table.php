<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agreement_field_values', function (Blueprint $table) {
            $table->id();

            // FK → boat_order_agreement
            $table->unsignedBigInteger('boat_order_agreement_id');

            // FK → fields
            $table->unsignedBigInteger('field_id');

            // Value entered by user
            $table->longText('value')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('boat_order_agreement_id');
            $table->index('field_id');

            // Constraints
            $table->unique(
                ['boat_order_agreement_id', 'field_id'],
                'agreement_field_unique'
            );

            $table->foreign('boat_order_agreement_id')
                  ->references('id')
                  ->on('boat_order_agreement')
                  ->onDelete('cascade');

            $table->foreign('field_id')
                  ->references('id')
                  ->on('fields')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agreement_field_values');
    }
};
