<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'super_admin']);

        $user = User::firstOrCreate([
            'email' => 'admin@tekt.com',
        ], [
            'name' => 'admin',
            'password' => Hash::make('01011263555'),
        ]);

        $user->assignRole($role);
    }
}
