<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalQuote extends Model
{
    use HasFactory;

    protected $fillable = ['quote','quote_by','user_id','theme_id','text_color'];

    protected $hidden = [
        'user_id'
    ];
    protected $casts = [
        'theme_id' => 'int'
    ];

    public function theme(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }
}
