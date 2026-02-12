<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expirence extends Model
{
    use HasFactory;
    protected $fillable = [
        'companyName',
        'jobTitle',
        'jobDetails',
        'startAt',
        'endAt',
    ];

    protected function casts():array{
        return [
            'startAt'=>'datetime:d M,Y',
            'endAt'=>'datetime:d M,Y'
        ];
    }

}
