<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountFieldsToPartTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // For part_order_option
        Schema::table('part_order_option', function (Blueprint $table) {
            if (!Schema::hasColumn('part_order_option', 'discount')) {
                $table->double('discount', 8, 2)->default(0)->after('retail_price');
            }
            if (!Schema::hasColumn('part_order_option', 'discount_type')) {
                $table->enum('discount_type', ['flat', 'percent'])->default('flat')->after('discount');
            }
            if (!Schema::hasColumn('part_order_option', 'final_price')) {
                $table->double('final_price', 8, 2)->default(0)->after('discount_type');
            }
        });

        // For parts_custom
        Schema::table('parts_custom', function (Blueprint $table) {
            if (!Schema::hasColumn('parts_custom', 'discount')) {
                $table->double('discount', 8, 2)->default(0)->after('retail_price');
            }
            if (!Schema::hasColumn('parts_custom', 'discount_type')) {
                $table->enum('discount_type', ['flat', 'percent'])->default('flat')->after('discount');
            }
            if (!Schema::hasColumn('parts_custom', 'final_price')) {
                $table->double('final_price', 8, 2)->default(0)->after('discount_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('part_order_option', function (Blueprint $table) {
            $table->dropColumn(['discount', 'discount_type', 'final_price']);
        });

        Schema::table('parts_custom', function (Blueprint $table) {
            $table->dropColumn(['discount', 'discount_type', 'final_price']);
        });
    }
}
