<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormAssignedProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('form_assigned_products', function (Blueprint $table) {
            $table->id();
            $table->string('form_name'); // Reference to the form
            $table->unsignedBigInteger('boat_module_id'); // Product
            $table->string('value')->nullable(); // Additional input (e.g., quantity)
            $table->unsignedBigInteger('user_id'); // Created by
            $table->timestamps();

            // Optional: Add foreign keys if relationships exist
            // $table->foreign('boat_module_id')->references('id')->on('boat_modules')->onDelete('cascade');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Optional indexes
            $table->index(['form_name', 'boat_module_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('form_assigned_products');
    }
}
