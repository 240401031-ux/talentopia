<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseEvent extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'courses_events';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'type',
        'description',
        'price',
        'schedule',
        'mentor_name',
        'quota',
        'location_type',
        'is_open',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'schedule' => 'datetime',
            'quota' => 'integer',
            'is_open' => 'boolean',
        ];
    }

    /**
     * Enrollments registered for this course or event.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_event_id');
    }

    /**
     * Users enrolled in this course or event.
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments', 'course_event_id', 'user_id')
            ->withPivot(['payment_status', 'certificate_url'])
            ->withTimestamps();
    }
}
