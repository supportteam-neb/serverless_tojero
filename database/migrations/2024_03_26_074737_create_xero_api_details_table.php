<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateXeroApiDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('xero_api_details', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tenant_id')->nullable();
            $table->string('tenant_name')->nullable();
            $table->mediumText('token')->nullable();
            $table->string('expires')->nullable();
            $table->string('refresh_token')->nullable();
            $table->mediumText('id_token')->nullable();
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
        Schema::dropIfExists('xero_api_details');
    }
}
