<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);

        $admin = User::create([
            'name'              => 'Super Admin',
            'email'             => 'admin123@yopmail.com',
            'password'          => Hash::make('Password123#'),
            'email_verified_at' => Carbon::now()
        ]);

        $admin->assignRole($adminRole);
    }
}
