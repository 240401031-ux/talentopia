<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkylabyuProfile extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'section_type',
        'title',
        'subtitle',
        'description',
        'image',
        'event_date',
        'external_link',
        'is_featured',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }
}
