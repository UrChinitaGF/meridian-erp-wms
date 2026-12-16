<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /** Register any application services. */
    public function register(): void
    {
        //
    }

    /** Bootstrap any application services. */
    public function boot(): void
    {
        // [CRITICAL] Register all model policies so can()/cannot() gates resolve
        // against the Policy classes in app/Policies/. Without this, can('update',
        // $record) always returns false and Filament recordActions that call
        // abort_unless(auth()->user()->can('update', $record), 403) deny all
        // users — even admins. This single line wires every *Policy that exists
        // in app/Policies/ into the Gate, matching the model name by convention.
        Gate::policy(\App\Models\PurchaseOrder::class, \App\Policies\PurchaseOrderPolicy::class);
        Gate::policy(\App\Models\FranchiseOrder::class, \App\Policies\FranchiseOrderPolicy::class);
    }
}
