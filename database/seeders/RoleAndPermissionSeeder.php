<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'administer application']);

        Permission::create(['name' => 'create booking']);
        Permission::create(['name' => 'view own bookings']);
        Permission::create(['name' => 'view all bookings']);
        Permission::create(['name' => 'edit booking']);

        Permission::create(['name' => 'perform retrait']);
        Permission::create(['name' => 'perform retour']);
        Permission::create(['name' => 'add avenant']);

        Permission::create(['name' => 'view own info']);

        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage agencies']);
        Permission::create(['name' => 'manage vehicles']);
        Permission::create(['name' => 'manage categories']);
        Permission::create(['name' => 'manage options']);
        Permission::create(['name' => 'manage garanties']);




        // Rôle Admin
        $roleAdmin = Role::create(['name' => 'Admin']);
        $roleAdmin->givePermissionTo(Permission::all());

        // Rôle Agent
        $roleAgent = Role::create(['name' => 'Agent']);
        $roleAgent->givePermissionTo([
            'create booking',
            'view all bookings',
            'edit booking',
            'perform retrait',
            'perform retour',
            'add avenant',
            'view own info',
        ]);

        // Rôle Client
        $roleClient = Role::create(['name' => 'Client']);
        $roleClient->givePermissionTo([
            'create booking',
            'view own bookings',
            'view own info',
        ]);




        $adminUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'ADMIN',
        ]);
        $adminUser->assignRole('Admin');

        $agentUser = User::factory()->create([
            'name' => 'Agent User',
            'email' => 'agent@example.com',
            'password' => bcrypt('password'),
            'role' => 'AGENT',
        ]);
        $agentUser->assignRole('Agent');

        $clientUser = User::factory()->create([
            'name' => 'Client User',
            'email' => 'client@example.com',
            'password' => bcrypt('password'),
            'role' => 'CLIENT',
        ]);
        $clientUser->assignRole('Client');


    }
}
