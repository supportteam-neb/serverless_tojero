<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MergeColorCodesIntoStatusesSeeder extends Seeder
{
    public function run()
    {
        $colors = DB::table('color_codes')->get();

        foreach ($colors as $color) {
            DB::table('statuses')
              ->where('label', $color->name)
              ->update([
                  'color_code' => $color->code,
                  'updated_at' => now(),
              ]);
        }
    }
}
