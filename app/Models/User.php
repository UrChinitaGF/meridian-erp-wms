<?php

namespace App\Models;

use App\Enums\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'branch_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    // [CRITICAL] RBAC entry point (invariant §6.5). Panel-level access:
    // ERP panel = Admin / Sales Manager / Warehouse Staff,
    // WMS panel = Admin / Branch User. Resource-level RBAC lives in Policies.
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'erp' => in_array($this->role, [UserRole::Admin, UserRole::SalesManager, UserRole::WarehouseStaff]),
            'wms' => in_array($this->role, [UserRole::Admin, UserRole::BranchUser, UserRole::Franchise]),
            default => false,
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isBranchUser(): bool
    {
        return $this->role === UserRole::BranchUser;
    }

    public function isFranchise(): bool
    {
        return $this->role === UserRole::Franchise;
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}

