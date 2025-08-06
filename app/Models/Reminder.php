<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = ['name','how_many','start_time','end_time','status','user_id'];

    protected $casts = [
        'how_many' => 'int',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'user_id' => 'int'
    ];

    protected $hidden = ['created_at','updated_at'];
}
