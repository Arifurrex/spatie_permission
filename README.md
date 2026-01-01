১️⃣ Install Laravel + Spatie Permission
composer create-project laravel/laravel spatie_demo
cd spatie_demo
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate

২️⃣ User Model এ Trait যোগ করা
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    protected $fillable = ['name', 'email', 'password'];
}

৩️⃣ Create Permissions & Roles Seeder
// database/seeders/RolePermissionSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Permissions
        Permission::create(['name' => 'create_product']);
        Permission::create(['name' => 'edit_product']);
        Permission::create(['name' => 'delete_product']);

        // Roles
        $adminRole = Role::create(['name' => 'admin']);
        $editorRole = Role::create(['name' => 'editor']);
        $staffRole = Role::create(['name' => 'staff']);

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all()); // admin gets all
        $editorRole->givePermissionTo(['create_product', 'edit_product']);
        $staffRole->givePermissionTo(['create_product']);

        // Create users
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ]);
        $editor = User::factory()->create([
            'name' => 'Editor User',
            'email' => 'editor@example.com',
            'password' => bcrypt('password')
        ]);
        $staff = User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => bcrypt('password')
        ]);

        // Assign roles to users
        $admin->assignRole('admin');
        $editor->assignRole('editor');
        $staff->assignRole('staff');
    }
}


Run Seeder:

php artisan db:seed --class=RolePermissionSeeder

৪️⃣ Route Protection Example
// routes/web.php

use Illuminate\Support\Facades\Route;

Route::get('/create-product', function () {
    return "Create Product Page";
})->middleware('permission:create_product');

Route::get('/edit-product', function () {
    return "Edit Product Page";
})->middleware('permission:edit_product');

Route::get('/delete-product', function () {
    return "Delete Product Page";
})->middleware('permission:delete_product');

৫️⃣ Testing in Tinker
php artisan tinker

$user = \App\Models\User::find(1); // admin
$user->can('delete_product'); // true

$user = \App\Models\User::find(2); // editor
$user->can('delete_product'); // false
$user->can('edit_product');   // true
