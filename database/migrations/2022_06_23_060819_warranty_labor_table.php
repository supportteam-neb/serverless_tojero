<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WarrantyLaborTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_labor', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('warranty_id');
            $table->integer('created_by');
            $table->integer('user_id');
            $table->integer('groupid');
            $table->integer('laboritemid');
            $table->string('comments')->nullable();
            $table->string('laborhours')->nullable();
            $table->string('hourrate')->nullable();
            $table->string('flatfee')->nullable();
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
        Schema::dropIfExists('warranty_labor');
    }
}
