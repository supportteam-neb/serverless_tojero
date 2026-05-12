<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLocationFieldsToPartCatalogDescriptionTable extends Migration
{
    public function up()
    {
         Schema::table('part_catalog_description', function (Blueprint $table) {
            if (!Schema::hasColumn('part_catalog_description', 'location')) {
                $table->string('location')->nullable()->after('qty');
            }
            if (!Schema::hasColumn('part_catalog_description', 'shelf_location')) {
                $table->string('shelf_location')->nullable()->after('location');
            }
        });
    }

    public function down()
    {
        Schema::table('part_catalog_description', function (Blueprint $table) {
            $table->dropColumn(['location', 'shelf_location']);
        });
    }
}
