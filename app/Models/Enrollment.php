<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'course_event_id',
        'payment_status',
        'certificate_url',
    ];

    /**
     * Enrolled user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Course or event associated with this enrollment.
     */
    public function courseEvent(): BelongsTo
    {
        return $this->belongsTo(CourseEvent::class, 'course_event_id');
    }
}
