<?php

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin permissions for the admin user (user_id = 1)
        Permission::create([
            'create_customer' => 1,
            'edit_customer' => 1,
            'delete_customer' => 1,
            'create_transaction' => 1,
            'edit_transaction' => 1,
            'delete_transaction' => 1,
            'generate_excel_reports' => 1,
            'mark_as_suspicious' => 1,
            'branch_permissions' => 1,
            'user_permissions' => 1,
            'branches' => '1,2,3,4', // Access to all branches
            'user_id' => 1,
            'local' => 1,
        ]);

        // Create limited permissions for other users
        for ($i = 2; $i <= 6; $i++) {
            Permission::create([
                'create_customer' => 1,
                'edit_customer' => 1,
                'delete_customer' => 0,
                'create_transaction' => 1,
                'edit_transaction' => 1,
                'delete_transaction' => 0,
                'generate_excel_reports' => 0,
                'mark_as_suspicious' => 1,
                'branch_permissions' => 0,
                'user_permissions' => 0,
                'branches' => '1', // Access to main branch only
                'user_id' => $i,
                'local' => 1,
            ]);
        }
    }
}



