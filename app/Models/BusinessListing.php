<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessListing extends Model
{
    protected $fillable = [
        'business_name',
        'slug',
        'category',
        'city',
        'state',
        'address',
        'description',
        'date_perk',
        'phone',
        'website_url',
        'google_maps_url',
        'owner_email',
        'manage_token',
        'rating_avg',
        'review_count',
        'is_verified',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rating_avg' => 'float',
            'review_count' => 'integer',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BusinessReview::class)->where('is_approved', true)->latest();
    }
}
