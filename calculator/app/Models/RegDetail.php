<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegDetail extends Model
{
    protected $table = 'reg_details';

    use HasFactory; 
    protected $fillable=[
        'name',
        'bDay',
        'gender',
        'age',
        'married'
    ];

    protected $casts=[
        'name'=>'string',
        'bDay'=>'date',
        'age'=>'integer',
        'gender'=>'string',
        'married'=>'boolean',

    ];
}
