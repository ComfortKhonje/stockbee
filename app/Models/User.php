<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_url',
        'phone',
        'is_active',
        'last_login_at',
        'kyc_status',
        'kyc_submitted_at',
        'kyc_verified_at',
        'user_type',
        'company_name',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'kyc_submitted_at' => 'datetime',
            'kyc_verified_at' => 'datetime',
        ];
    }

    /**
     * The roles that belong to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('name', $roles)->exists();
    }

    /**
     * Assign a role to the user.
     */
    public function assignRole(string $role): void
    {
        $roleModel = Role::where('name', $role)->first();
        if ($roleModel && !$this->hasRole($role)) {
            $this->roles()->attach($roleModel->id);
        }
    }

    /**
     * Remove a role from the user.
     */
    public function removeRole(string $role): void
    {
        $roleModel = Role::where('name', $role)->first();
        if ($roleModel) {
            $this->roles()->detach($roleModel->id);
        }
    }

    /**
     * Get user's role names.
     */
    public function getRoleNames(): array
    {
        return $this->roles()->pluck('name')->toArray();
    }

    /**
     * Check if user is an investor.
     */
    public function isInvestor(): bool
    {
        return $this->user_type === 'investor' || $this->hasRole('investor');
    }

    /**
     * Check if user is a broker.
     */
    public function isBroker(): bool
    {
        return $this->user_type === 'broker' || $this->hasRole('broker');
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Get KYC status with display information.
     */
    public function getKycStatusInfo(): array
    {
        $statuses = [
            'pending' => [
                'label' => 'Verification Pending',
                'color' => 'yellow',
                'icon' => '🟡',
                'description' => 'Please complete your KYC verification to access all features.'
            ],
            'under_review' => [
                'label' => 'Under Review',
                'color' => 'orange',
                'icon' => '🟠',
                'description' => 'Your documents are being reviewed. You will be notified once approved.'
            ],
            'verified' => [
                'label' => 'Verified',
                'color' => 'green',
                'icon' => '🟢',
                'description' => 'Your account is fully verified and active.'
            ],
            'rejected' => [
                'label' => 'Action Required',
                'color' => 'red',
                'icon' => '🔴',
                'description' => 'Please review the requirements and resubmit your documents.'
            ],
            'suspended' => [
                'label' => 'Account Suspended',
                'color' => 'red',
                'icon' => '🔴',
                'description' => 'Your account has been suspended. Please contact support.'
            ]
        ];

        return $statuses[$this->kyc_status] ?? $statuses['pending'];
    }

    /**
     * Check if user has full trading access.
     */
    public function hasTradingAccess(): bool
    {
        return $this->kyc_status === 'verified' && $this->is_active;
    }

    /**
     * Check if user can access broker features.
     */
    public function canAccessBrokers(): bool
    {
        return $this->hasTradingAccess() || $this->isAdmin();
    }

    /**
     * Get user's display name for navigation.
     */
    public function getDisplayName(): string
    {
        $nameParts = explode(' ', $this->name);
        if (count($nameParts) >= 2) {
            return $nameParts[0] . ' ' . substr($nameParts[1], 0, 1) . '.';
        }
        return $this->name;
    }

    /**
     * Get user's company name or fallback.
     */
    public function getCompanyName(): string
    {
        return $this->company_name ?? 'StockBee';
    }
}
