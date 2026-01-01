<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // permission
        Permission::create(['name'=>'create_product']);
        Permission::create(['name'=>'edit_product']);
        Permission::create(['name'=>'delete_product']);

        // role
        $adminRole=Role::create(['name'=>'admin']);
        $editorRole=Role::create(['name'=>'editor']);
        $staffRole=Role::create(['name'=>'staff']);

        // assign permission to roles
        $adminRole->givePermissionTo(Permission::all());
        $editorRole->givePermissionTo(['create_product','edit_product']);
        $staffRole->givePermissionTo(['create_product']);

        // create user
        $admin = User::factory()->create([
              'name'=>'Admin user',
              'email'=>'admin@example.com',
              'password'=>bcrypt('password'),
        ]);

        $editor = User::factory()->create([
            'name'=>'editor user',
            'email'=>'editor@example.com',
            'password'=>bcrypt('password'),
        ]);
         $staff = User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => bcrypt('password')
        ]);

        // assign roles to users
        $admin->assignRole('admin');
        $editor->assignRole('editor');
        $staff->assignRole('staff');
    }
}
