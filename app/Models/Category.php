<?php

namespace App\Models;

use App\Enum\SubscriptionStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['title','icon','category_type_id','is_premium','status'];


    protected $casts = [
        'category_type_id'=>'int',
        'is_premium'=>'bool'
    ];

    protected $hidden = ['status'];

    public function categoryType(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CategoryType::class);
    }

    public function getIconAttribute($value): string
    {
        // Check if the request is an API request
        if (request()->is('api/*') && !empty($value)) {
            // Return the full URL for API requests
            return url($value);
        }

        // Return only the path for web requests
        return $value;
    }
    public function getIsPremiumAttribute($value): bool
    {
        // Check if the request is an API request
        if (request()->is('api/*') && auth('api')->user()->is_premium) {
            return false;
        }
        return $value;
    }

}
