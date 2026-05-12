<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShippingMethodSeeder extends Seeder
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
                'carrier'    => 'AAA Cooper',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'ABF',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Averitt',
                'createdat' => Carbon::now(),
                'updatedat' => Carbon::now(),
            ],
            [
                'carrier'    => 'CCTruck',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'CEB Trucking',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Central Freight',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Conway',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'DHL',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'EBT Freight',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Estes',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Express Boat Transport',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'FedEx',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'HDL',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Holland',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Horizon Transport',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'HQ Marine Transportation',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'LaserShip',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Miscellaneous',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Oak Harbor',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'ODFL',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'OnTrac',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Peninsula',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Peters & May_Transportation',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Pilot',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'R+L Carriers',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'RDWY',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Roadrunner',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Ryder',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'SAIA',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'SEFL(Pro)',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'TNT',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Trans Global',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'UPS',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'USPS',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'Volunteer Marine Transport',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'carrier'    => 'XPO',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('shipping_method')->insert($data);
    }
}
