<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->string('userornew')->after('in_customer')->nullable();
            $table->string('passenger_number')->after('userornew')->nullable();
            $table->string('boat_location')->after('passenger_number')->nullable();
            $table->string('warranty_type')->after('boat_location')->nullable();
            $table->string('water_type')->after('warranty_type')->nullable();
          //  $table->string('size')->after('water_type')->nullable();
            $table->string('recommendboat')->after('size')->nullable();
            $table->string('comments')->after('recommendboat')->nullable();
            $table->date('nextapproachdate')->after('comments')->nullable();
             $table->string('newbuyboat')->after('nextapproachdate')->nullable();
              $table->string('boatvalue')->after('newbuyboat')->nullable();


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
