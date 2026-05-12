<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyCustomLaborTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_custom_labor', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('warranty_id')->unsigned();
            $table->integer('created_by')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->string('labor_name');
            $table->text('comments')->nullable();
            $table->decimal('laborhours', 8, 2)->nullable();
            $table->decimal('hourrate', 8, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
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
        Schema::dropIfExists('warranty_custom_labor');
    }
}
