<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTiersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tiers', function (Blueprint $table) {
            $table->id();
            $table->string('tier_name');
            $table->integer('max_dealers');
            $table->integer('max_crm');
            $table->string('xero_integration');
            $table->string('warranty_management');
            $table->string('parts_management');
            $table->string('home_dashboard');
            $table->string('multiple_currency');
            $table->integer('created_by');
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
        Schema::dropIfExists('tiers');
    }
}
