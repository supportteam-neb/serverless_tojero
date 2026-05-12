<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgreementFormFieldTable extends Migration
{
    public function up()
    {
        Schema::create('agreement_form_field', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('agreement_form_id');
            $table->unsignedBigInteger('field_id');

            $table->timestamps();

            // prevent duplicate assignment
            $table->unique(['agreement_form_id', 'field_id']);

            // foreign keys
            $table->foreign('agreement_form_id')
                ->references('id')
                ->on('agreement_forms')
                ->onDelete('cascade');

            $table->foreign('field_id')
                ->references('id')
                ->on('fields')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('agreement_form_field');
    }
}

