<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganizationSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organization_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_key')->unique();
            $table->string('logo')->nullable();
            $table->string('header_background_color')->default('#1a4d80');

            // Default module names (can be renamed per org later)
            $table->string('crm')->default('CRM');
            $table->string('customer')->default('Customers');
            $table->string('part')->default('Part');
            $table->string('warranty')->default('Warranty');
            $table->string('marketplace')->default('Marketplace');
            $table->string('billing')->default('Billing');
            $table->string('svccomm')->default('SvcComm');
            $table->string('dealers')->default('Dealers');
            $table->string('documents')->default('Documents');
            $table->string('news')->default('News');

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
        Schema::dropIfExists('organization_settings');
    }
}
