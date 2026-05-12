<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCrmCustomerFieldsInCustomerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->string('kids')->after('next_contact_date')->nullable();
            $table->string('animals')->after('kids')->nullable();
            $table->string('holiday_location')->after('animals')->nullable();
            $table->string('brand_name')->after('holiday_location')->nullable();
            $table->string('model_name')->after('brand_name')->nullable();
            $table->string('size')->after('model_name')->nullable();
            $table->string('engine_preference')->after('size')->nullable();
            $table->string('colour')->after('engine_preference')->nullable();
            $table->string('use')->after('colour')->nullable();
            $table->string('non_negotiable')->after('use')->nullable();
            $table->string('purchase_time')->after('non_negotiable')->nullable();
            $table->string('current_boat')->after('purchase_time')->nullable();
            $table->string('previous_owned_boat')->after('current_boat')->nullable();
            $table->string('boating_history')->after('previous_owned_boat')->nullable();
            $table->boolean('demo')->after('boating_history')->default(0);
            $table->string('prospect_status')->after('demo')->nullable();
            $table->boolean('in_crm')->after('prospect_status')->default(0);
            $table->string('in_customer')->after('in_crm')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer', function (Blueprint $table) {
            //
        });
    }
}
