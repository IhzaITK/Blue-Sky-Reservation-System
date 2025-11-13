<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $perms = ['manage users','manage restaurants','manage menus','manage promotions','manage reservations','view reservations'];
        foreach ($perms as $p) Permission::firstOrCreate(['name'=>$p]);

        $admin = Role::firstOrCreate(['name'=>'admin']);
        $admin->syncPermissions(Permission::all());

        $manager = Role::firstOrCreate(['name'=>'manager']);
        $manager->syncPermissions(['view reservations']);

        $staff = Role::firstOrCreate(['name'=>'staff']);
        $staff->syncPermissions(['manage reservations','view reservations']);

        // create initial admin
        $u = User::firstOrCreate(['email'=>'admin@example.com'], [
            'name'=>'Admin',
            'password'=>bcrypt('password'),
        ]);
        $u->assignRole('admin');
    }
}
