<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWarrantyTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->integer('customer_id');
            $table->string('dealer_claim')->nullable();
            $table->string('hull_id');
            $table->integer('user_id');
            $table->double('total_claim')->nullable();
            $table->string('dcid_claim')->nullable();
            $table->string('mfg_claim')->nullable();
            $table->date('last_submitted')->nullable();
            $table->date('first_submitted')->nullable();
            $table->double('total_labor')->nullable();
            $table->double('total_parts')->nullable();
            $table->double('total_tax')->nullable();
            $table->string('awaiting_parts_return')->nullable();
            $table->string('engine_hours')->nullable();
            $table->date('failure')->nullable();
            $table->date('pending_approval')->nullable();
            $table->date('accepted')->nullable();
            $table->date('declined')->nullable();
            $table->date('info_required')->nullable();
            $table->date('work_completed')->nullable();
            $table->date('paid')->nullable();
            $table->date('delivered')->nullable();
            $table->date('wty_transfered')->nullable();
            $table->string('mfg_parts_system')->nullable();
            $table->integer('req_shipping')->default(0);
            $table->string('status')->nullable();
            $table->boolean('delete_status')->default(0);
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
        Schema::dropIfExists('warranty');
    }
}
