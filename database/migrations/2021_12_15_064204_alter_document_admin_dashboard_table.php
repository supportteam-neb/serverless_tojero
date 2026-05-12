<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterDocumentAdminDashboardTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('documents_in_admin_dashboard', function (Blueprint $table) {
           $table->boolean('access')->after('document')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('documents_in_admin_dashboard', function (Blueprint $table) {
            $table->dropColumn('access');
        });
    }
}
