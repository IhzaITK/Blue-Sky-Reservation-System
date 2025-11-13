<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Restaurant;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        // create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $staff = Role::firstOrCreate(['name' => 'staff']);

        // permissions (optional)
        Permission::firstOrCreate(['name' => 'manage menus']);
        Permission::firstOrCreate(['name' => 'view menus']);

        $admin->givePermissionTo(['manage menus','view menus']);
        $manager->givePermissionTo(['manage menus','view menus']);
        $staff->givePermissionTo(['view menus']);

        // create sample restaurants if none exist
        $r1 = Restaurant::first() ?: Restaurant::create(['name'=>'Resto A','description'=>'desc A']);
        $r2 = Restaurant::skip(1)->first() ?: Restaurant::create(['name'=>'Resto B','description'=>'desc B']);

        // create users
        $adminUser = User::firstOrCreate(['email'=>'admin@example.com'], [
            'name'=>'Admin',
            'password'=>bcrypt('password'),
            'restaurant_id'=>null,
        ]);
        $adminUser->assignRole('admin');

        $staffUser = User::firstOrCreate(['email'=>'staff@restoa.local'], [
            'name'=>'Staff A',
            'password'=>bcrypt('password'),
            'restaurant_id'=>$r1->id,
        ]);
        $staffUser->assignRole('staff');

        $managerUser = User::firstOrCreate(['email'=>'manager@restob.local'], [
            'name'=>'Manager B',
            'password'=>bcrypt('password'),
            'restaurant_id'=>$r2->id,
        ]);
        $managerUser->assignRole('manager');
    }
}
