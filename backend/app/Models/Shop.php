<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shop extends Model
{
    use HasTranslations, HasUniqueSlug;

    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'suspended' => 'Suspended',
    ];

    // Status and review fields only change through the methods below.
    protected $fillable = ['name', 'description', 'phone', 'bank_code', 'account_name', 'account_number'];

    protected $hidden = ['account_number', 'chapa_subaccount_id'];

    protected $attributes = ['status' => 'pending'];

    protected $translatable = ['description'];

    protected function casts(): array
    {
        return [
            'description' => 'array',
            'account_number' => 'encrypted',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function approve(User $reviewer): void
    {
        $this->review('approved', $reviewer);
    }

    public function reject(User $reviewer, string $reason): void
    {
        $this->review('rejected', $reviewer, $reason);
    }

    public function suspend(User $reviewer, string $reason): void
    {
        $this->review('suspended', $reviewer, $reason);
    }

    private function review(string $status, User $reviewer, ?string $reason = null): void
    {
        $this->forceFill([
            'status' => $status,
            'rejection_reason' => $reason,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();
    }
}
