<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterOrganizationSettingsAddHeaderExtras extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('organization_settings', function (Blueprint $table) {
            $table->string('searchplaceholder')->default('Search HIN/BO/PO/WC IDs')->after('news');
            $table->string('headerfontcolor')->default('#fff')->after('news');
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
