<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cal extends Model
{
    protected $table='cals';

    use HasFactory;
    protected $fillable=[
        'val_1',
        'val_2',
        'result',
        'type'
    ];

    protected $casts=[
        'val_1'=>'decimal:2',
        'val_2'=>'decimal:2',
        'result'=>'decimal:2',
    ];
}


    

