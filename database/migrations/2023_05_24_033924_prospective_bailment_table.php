<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProspectiveBailmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prospective_bailment', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('prospective_id');
            $table->integer('user_id');
            $table->string('surname')->nullable();
            $table->string('givenname')->nullable();
            $table->float('age')->nullable();
            $table->date('dob')->nullable();
            $table->string('drno')->nullable();
            $table->date('drexpiry')->nullable();
            $table->string('work')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('zip')->nullable();
            $table->string('years_living')->nullable();
            $table->date('dateappointed')->nullable();
            $table->boolean('share_holder')->default(0);
            $table->float('ownership')->nullable();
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
