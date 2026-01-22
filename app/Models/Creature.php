<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Creature extends Model
{
    protected $fillable = [
        'name',
        'scientific_name',
        'japanese_name',
        'birth_date',
        'arrival_date',
        'weight_g',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'arrival_date' => 'date',
        'weight_g' => 'decimal:2',
    ];
}
