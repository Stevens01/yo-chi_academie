<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
         // Création de l'utilisateur
        $user = User::create([
            'name' => 'Ariel PADONOU',
            'email' => 'padonouariel01@gmail.com',
            'password' => bcrypt('Ariel@2001'),
        ]);
        // Créer des rôles
        $role1 = Role::firstOrCreate(['name' => 'admin']);
        $role2 = Role::firstOrCreate(['name' => 'enseignant']);
        $role3 = Role::firstOrCreate(['name' => 'parent']);
        $role4 = Role::firstOrCreate(['name' => 'eleve']);

        // Créer des permissions
        $permission1 = Permission::firstOrCreate(['name' => 'gusers']);
        $permission2 = Permission::firstOrCreate(['name' => 'list_notes']);
        $permission3 = Permission::firstOrCreate(['name' => 'edit_notes']);
        $permission4 = Permission::firstOrCreate(['name' => 'view_timetables']);
        $permission5 = Permission::firstOrCreate(['name' => 'view_documents']);
        $permission6 = Permission::firstOrCreate(['name' => 'view_grades']);
        $permission7 = Permission::firstOrCreate(['name' => 'view_attendance']);
        $permission8 = Permission::firstOrCreate(['name' => 'manage_activities']);
        $permission9 = Permission::firstOrCreate(['name' => 'send_messages']);
        $permission10 = Permission::firstOrCreate(['name' => 'receive_messages']);

       


        // Attribution du rôle à l'utilisateur
        $user->assignRole($role1);

        // Attribution des permissions au rôle (ou directement à l'utilisateur)
        $role1->givePermissionTo([$permission1, $permission2, $permission3, $permission4, $permission5, $permission6, $permission7, $permission8, $permission9, $permission10]);
        // ou
        // $user->givePermissionTo([$permission1, $permission2]);
    }
}
