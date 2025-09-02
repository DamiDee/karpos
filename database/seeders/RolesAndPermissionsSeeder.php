<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Role;
// use Spatie\Permission\Models\Permission;
use Database\Seeders\RolesAndPermissionsSeeder;
use App\Models\User; // <--- Add this line
use App\Models\Member; 

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // // Reset cached roles and permissions
        // app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        // $this->call(RolesAndPermissionsSeeder::class);
        // // Create Permissions (examples)
        // Permission::create(['name' => 'view members']);
        // Permission::create(['name' => 'create members']);
        // Permission::create(['name' => 'edit members']);
        // Permission::create(['name' => 'delete members']);
        // Permission::create(['name' => 'view groups']);
        // Permission::create(['name' => 'create groups']);
        // Permission::create(['name' => 'edit groups']);
        // Permission::create(['name' => 'delete groups']);
        // Permission::create(['name' => 'manage group members']); // Permission to add/remove members from groups

        // // Create Roles and Assign Permissions
        // $adminRole = Role::create(['name' => 'admin']);
        // $adminRole->givePermissionTo(Permission::all()); // Admins get all permissions

        // $memberRole = Role::create(['name' => 'member']);
        // // Assign basic permissions to members (we'll refine this later)
        // $memberRole->givePermissionTo([
        //     'view members', // Maybe just view their own profile later
        //     'view groups',
        //     // Add other permissions members should have by default
        // ]);

        // Example: Create a super-admin user and assign the 'admin' role
        $superAdminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'], // Find by email
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'), // Set password if creating
                'is_admin' => true, // <--- Set the admin flag
            ]
        );



        $superAdminUser->update(['is_admin' => true]);
        //$superAdminUser->assignRole('admin');

        // Create/Find the corresponding Member for the admin user
        $adminMember = Member::firstOrCreate(
            ['email' => 'admin@example.com'], // Use email to find or create the member
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                // Set other required member fields if creating a new member
                'status' => 'Active',
                'join_date' => now(),
            ]
       );

       // Link the admin User to the admin Member
       if ($adminMember->user_id !== $superAdminUser->id) { // Only link if not already linked
        $adminMember->user()->associate($superAdminUser); // Associate the user with the member
        $adminMember->save(); // Save the member to update the user_id column
   }

   // Create/Find a regular user
   $regularUser = User::firstOrCreate(
    ['email' => 'member@example.com'],
    [
        'name' => 'Regular Member',
        'password' => bcrypt('password'),
        'is_admin' => false, // Ensure flag is false
    ]
);
$regularUser->update(['is_admin' => false]);

// Create/Find a corresponding Member for the regular user
$regularMember = Member::firstOrCreate(
    ['email' => 'member@example.com'],
    [
        'first_name' => 'Regular',
        'last_name' => 'Member',
        // Set other required member fields
         'status' => 'Active',
        'join_date' => now(),
    ]
);

// Link the regular User to the regular Member
if ($regularMember->user_id !== $regularUser->id) { // Only link if not already linked
    $regularMember->user()->associate($regularUser);
    $regularMember->save();
}

    }
}