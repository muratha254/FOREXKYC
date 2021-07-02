<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('create_customer', function ($user) {
            return $user->permission->create_customer == 1;
        });
        Gate::define('edit_customer', function ($user) {
            return $user->permission->edit_customer == 1;
        });
        Gate::define('delete_customer', function ($user) {
            return $user->permission->delete_customer == 1;
        });
        Gate::define('create_transaction', function ($user) {
            return $user->permission->create_transaction == 1;
        });
        Gate::define('edit_transaction', function ($user) {
            return $user->permission->edit_transaction == 1;
        });
        Gate::define('delete_transaction', function ($user) {
            return $user->permission->delete_transaction == 1;
        });
        Gate::define('generate_excel_reports', function ($user) {
            return $user->permission->generate_excel_reports == 1;
        });
        Gate::define('mark_as_suspicious', function ($user) {
            return $user->permission->mark_as_suspicious == 1;
        });
        Gate::define('branch_permissions', function ($user) {
            return $user->permission->branch_permissions == 1;
        });
        Gate::define('user_permissions', function ($user) {
            return $user->permission->user_permissions == 1;
        });
        Gate::define('branches', function ($user) {
            return $user->permission->branches == 1;
        });
        Gate::define('is_admin', function ($user) {
            return $user->is_admin == 1;
        });

        //'create_customer', 'edit_customer', 'delete_customer', 'create_transaction', 'edit_transaction', 'delete_transaction', 'generate_excel_reports', 'mark_as_suspicious', 'branch_permissions', 'user_permissions', 'branches','user_id',
    }
}
