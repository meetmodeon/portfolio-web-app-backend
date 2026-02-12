<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bio extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'short_desc',
        'address',
        'social_links',
        'bioImage',
        'aboutImage',
        'skills'
    ];

    protected $casts = [
        'social_links'=>'array',
        'skills'=>'array'
    ];
}
