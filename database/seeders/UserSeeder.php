<?php namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Class BoatsSeeder
 *
 * @package Databases\Seeder
 * @author  Ashish.Jain
 */
class UserSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $passwd = '123';

        $data = [
            [
                'name'       => 'AJ',
                'address'    => '2-A',
                'city'       => 'Mumbai',
                'state'      => 'MH',
                'zip'        => '401101',
                'country'    => 'IN',
                'phone'      => '9699185999',
                'email'      => 'admin@gmail.com',
                'is_admin'   => true,
                'role'       => 'admin',
                'password'   => Hash::make($passwd),
                'boats'      => 'Tigeboats',
                'percentage' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name'       => 'Mo',
                'address'    => '2-A',
                'city'       => 'Mumbai',
                'state'      => 'MH',
                'zip'        => '401101',
                'country'    => 'IN',
                'phone'      => '9699185999',
                'email'      => 'admin@onlinewebtutorblog.com',
                'is_admin'   => false,
                'role'       => 'admin',
                'password'   => Hash::make($passwd),
                'boats'      => 'Indmar',
                'percentage' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name'       => 'seet',
                'address'    => '2-A',
                'city'       => 'Mumbai',
                'state'      => 'MH',
                'zip'        => '401101',
                'country'    => 'IN',
                'phone'      => '9699185999',
                'email'      => 'admin@onlinewebtutorblog.com',
                'is_admin'   => false,
                'role'       => 'admin',
                'password'   => Hash::make($passwd),
                'boats'      => 'Supra Boats',
                'percentage' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('users')->insert($data);
    }
}
