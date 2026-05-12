<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyProductMapTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('warranty_product_map', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('boat_id');  // Change type if your boat_id is different
            $table->text('product'); // Using text since you asked for product as text
            $table->timestamps();

            // Optional: If boat_id references another table, add foreign key
            // $table->foreign('boat_id')->references('id')->on('boats')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('warranty_product_map');
    }
}
