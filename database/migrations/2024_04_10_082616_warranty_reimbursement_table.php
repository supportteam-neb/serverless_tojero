<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WarrantyReimbursementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_reimbursement', function (Blueprint $table) {
            $table->increments('id');
            $table->string('warranty_id')->nullable();
            $table->string('created_by')->nullable();
            $table->json('parts')->nullable();
            $table->json('labor')->nullable();
            $table->json('shipping')->nullable();
            $table->double('total_reimbursement',8,5)->nullable();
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
        //
    }
}
