<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brandings', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('branding_logo');
        $table->string('fullcompany');
        $table->string('phone');
        $table->string('email_address');
        $table->string('company');
        $table->text('address');
        $table->string('abn');
        $table->unsignedBigInteger('bankaccount_id')->nullable();
        $table->unsignedBigInteger('bankaccountaud_id')->nullable();
        $table->mediumText('footer_text');
        $table->string('abn_label')->nullable()->default('ABN');
        $table->string('clone_type')->nullable()->default('new');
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
        Schema::dropIfExists('brandings');
    }
}
