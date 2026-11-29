<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'whatsapp',
        'is_verified',
        'wallet_balance',
        'alias_name',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'is_verified' => 'boolean',
            'wallet_balance' => 'decimal:2',
        ];
    }

    /**
     * Orders placed by this user as a customer.
     */
    public function customerOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    /**
     * Orders assigned to this user as a worker or booster.
     */
    public function workerOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'worker_id');
    }

    /**
     * Order progress logs created by this user.
     */
    public function orderLogs(): HasMany
    {
        return $this->hasMany(OrderLog::class, 'updated_by');
    }

    /**
     * Academy enrollments belonging to this user.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Courses and events the user is enrolled in.
     */
    public function coursesEvents(): BelongsToMany
    {
        return $this->belongsToMany(CourseEvent::class, 'enrollments', 'user_id', 'course_event_id')
            ->withPivot(['payment_status', 'certificate_url'])
            ->withTimestamps();
    }

    /**
     * Wallet withdrawal requests submitted by this user.
     */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    /**
     * Get the client-facing alias name for worker/booster privacy.
     */
    public function displayAlias(): string
    {
        return $this->alias_name ?: $this->name;
    }
}
