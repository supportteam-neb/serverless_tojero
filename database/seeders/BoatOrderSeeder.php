<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BoatOrderSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'order_id'         => 1,
                'dc_id'            => '407067',
                'invoice'          => '123799',
                'mfg_status'       => 'PreProduction(C)',
                'mfg'              => 'Tige Boats',
                'year'             => '2022',
                'model'            => 'Tige 23',
                'color'            => 'Pink',
                'engine'           => 'Indmar Raptor 400',
                'unique_id'        => 'US-TX000123',
                'ordered_by'       => date('Y-m-d H:i:s'),
                'req_ship'         => date('Y-m-d H:i:s'),
                'planned_pre_prod' => date('Y-m-d H:i:s'),
                'est_ship'         => date('Y-m-d H:i:s'),
                'user_id'          => 1,
                'model_id'         => 1,
                'data'             => json_encode(["768", "769"]),
                'status'           => 0,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
        ];

        DB::table('boat_order')->insert($data);
    }
}
