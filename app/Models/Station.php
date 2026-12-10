<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'owner_name',
        'station_type',
        'location',
        'contact_number',
        'email',
        'business_hours',
        'description',
        'rating',
        'status',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:1',
            'is_approved' => 'boolean',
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

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
