<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceCommunicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_communications', function (Blueprint $table) {
            $table->id();
            $table->integer('mfg');
            $table->string('name');
            $table->string('level')->nullable();
            $table->string('communication')->nullable();
            $table->string('safety_recall')->nullable();
            $table->string('recall_issued_by')->nullable();
            $table->dateTime('recall_date')->nullable();
            $table->string('coverage_type')->nullable();
            $table->string('must_be_corrected')->nullable();
            $table->mediumText('description')->nullable();
            $table->tinyInteger('delete_status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_communications');
    }
}
