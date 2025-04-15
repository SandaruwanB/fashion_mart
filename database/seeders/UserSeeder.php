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
        $sellerRole = Roles::where('name', 'seller')->first();
        $buyerRole = Roles::where('name', 'buyer')->first();

        if (!$adminRole){
            $this->call(RoleSeeder::class);
            $adminRole = Roles::where('name', 'admin')->first();
            $sellerRole = Roles::where('name', 'seller')->first();
            $buyerRole = Roles::where('name', 'buyer')->first();
        }

        $users = [
            [
                'name' => 'Master User',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin@123'),
                'role_id' => $adminRole->id
            ],[
                'name' => 'Seller User',
                'email' => 'seller@gmail.com',
                'password' => Hash::make('seller@123'),
                'role_id' => $sellerRole->id
            ],[
                'name' => 'Buyer User',
                'email' => 'buyer@gmail.com',
                'password' => Hash::make('buyer@123'),
                'role_id' => $buyerRole->id
            ]
        ];

        foreach ($users as $user){
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
