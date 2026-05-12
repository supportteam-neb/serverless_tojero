<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('email')->unique();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->boolean('company_owned')->default(0);
            $table->string('companyname')->nullable();
            $table->date('birthday')->nullable();
            $table->string('alt_contact_type')->nullable();
            $table->string('alt_firstname')->nullable();
            $table->string('alt_lastname')->nullable();
            $table->date('alt_birthday')->nullable();
            $table->string('cust_type')->nullable();
            $table->integer('dealer');
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address1')->nullable();
            $table->string('address2')->nullable();
            $table->string('zip')->nullable();
            $table->string('homephone')->nullable();
            $table->string('cellphone')->nullable();
            $table->string('companyphone')->nullable();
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
        Schema::dropIfExists('customers');
    }
}
