<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create(
            [
                'name'       => 'Mohsin khan',
                'email'      => 'khanmohsin005@gmail.com',
                'address'    => '704',
                'city'       => 'miraroad',
                'state'      => 'MH',
                'zip'        => '401107',
                'country'    => 'India',
                'phone'      => '12458',
                'password'   => Hash::make('123'),
                'role'       => 'admin',
                'boats'      => json_encode(["4", "5"]),
                'percentage' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

        $role = Role::find(1);

        $permissions = Permission::pluck('id', 'id')->all();

        $role->syncPermissions($permissions);

        $user->assignRole([$role->id]);
    }
}
