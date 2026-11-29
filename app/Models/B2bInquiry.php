<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class B2bInquiry extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'school_name',
        'city_riau',
        'pic_name',
        'pic_whatsapp',
        'program_type',
        'message',
        'status',
    ];
}
