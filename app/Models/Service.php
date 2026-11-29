<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'pillar',
        'category',
        'name',
        'slug',
        'description',
        'base_price',
        'unit_type',
        'is_slot_open',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'is_slot_open' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Orders placed for this service.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
