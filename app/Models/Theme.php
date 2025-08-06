<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;


    protected $fillable = ['title','type','status','image','video','is_premium'];

    protected $casts = [
        'is_premium' => 'boolean'
    ];

    protected $hidden = [
        'status'
    ];
    public function getIsPremiumAttribute($value): bool
    {
        // Check if the request is an API request
        if (request()->is('api/*') && auth('api')->user()->is_premium) {
            return false;
        }
        return $value;
    }
    public function getImageAttribute($value): string | null
    {
        // Check if the request is an API request
        if (request()->is('api/*') && !empty($value)) {
            // Return the full URL for API requests
            return url($value);
        }

        // Return only the path for web requests
        return $value;
    }
    public function getVideoAttribute($value): string | null
    {
        // Check if the request is an API request
        if (request()->is('api/*') && !empty($value)) {
            // Return the full URL for API requests
            return url($value);
        }

        // Return only the path for web requests
        return $value;
    }
}
