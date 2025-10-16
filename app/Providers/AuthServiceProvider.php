<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Loan;
use App\Models\Item;
use App\Policies\ItemPolicy;
use Spatie\Permission\Models\Role;
use App\Policies\RolePolicy;
use App\Policies\SpatieRolePolicy;
use App\Policies\SpatiePermissionPolicy;
use App\Models\Kode;
use App\Policies\KodePolicy;
use Spatie\Permission\Models\Permission;
use App\Policies\UserPolicy;
use App\Models\User;
use App\Policies\LoanPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Role::class => RolePolicy::class,
        Role::class => SpatieRolePolicy::class,
        User::class => UserPolicy::class,
        Permission::class => SpatiePermissionPolicy::class,
        Item::class => ItemPolicy::class,// 'App\Models\Model' => 'App\Policies\ModelPolicy',
        Loan::class => LoanPolicy::class,
        Kode::class => KodePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
    }
}
