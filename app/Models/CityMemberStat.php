<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityMemberStat extends Model
{
    public $timestamps = false;

    protected $table = 'city_member_stats';

    protected $fillable = [
        'city',
        'state',
        'total_members',
        'online_members',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'total_members' => 'integer',
            'online_members' => 'integer',
            'updated_at' => 'datetime',
        ];
    }
}
