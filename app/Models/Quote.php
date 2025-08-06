<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = ['quote','quote_by','category_id','status'];

    protected $casts = [
        'category_id' => 'int',
        'is_favorite' => 'boolean'
    ];

    protected $hidden = ['status','pivot'];


    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
       return $this->belongsTo(Category::class);
    }

    public function favorites(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class,'user_quote','quote_id','user_id');
    }

}
