<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'brief_text',
        'attachment_path',
        'encrypted_game_creds',
        'addons_json',
        'result_file_path',
        'revision_notes',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'encrypted_game_creds',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'encrypted_game_creds' => 'encrypted:array',
            'addons_json' => 'array',
        ];
    }

    /**
     * Parent order for these details.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
