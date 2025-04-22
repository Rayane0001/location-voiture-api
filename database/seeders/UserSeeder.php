<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'admin1';
        $user->email = 'admin@gmail.com';
        $user->password = bcrypt('password');
        $user->role = 'ADMIN';
        $user->assignRole('Admin');
        $user->save();

        $user = new User();
        $user->name = 'client1';
        $user->email = 'client@gmail.com';
        $user->password = bcrypt('password');
        $user->role = 'CLIENT';
        $user->assignRole('Client');
        $user->save();

        $user = new User();
        $user->name = 'agent1';
        $user->email = 'agent@gmail.com';
        $user->password = bcrypt('password');
        $user->role = 'AGENT';
        $user->assignRole('Agent');
        $user->save();

        User::factory()->count(5)->create();

    }
}
