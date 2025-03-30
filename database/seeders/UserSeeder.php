<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Roles;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Roles::where('name', 'admin')->first();

        if (!$adminRole){
            $this->call(RoleSeeder::class);
            $adminRole = Roles::where('name', 'admin')->first();
        }

        User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Master User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin@123'),
            'role_id' => $adminRole->id
        ]);
    }
}
