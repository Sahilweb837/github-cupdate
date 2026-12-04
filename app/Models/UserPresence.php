<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPresence extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $table = 'user_presence';

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_id',
        'city',
        'state',
        'is_online',
        'in_video_queue',
        'last_active_at',
    ];

    protected function casts(): array
    {
        return [
            'is_online' => 'boolean',
            'in_video_queue' => 'boolean',
            'last_active_at' => 'datetime',
        ];
    }
}
