<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'id',
        'name',
        'class',
        'is_super',
        'size',
        'max_deep',
        'min_deep',
        'babies',
        'babies_size',
        'created_at',
        'updated_at'
    ];
}
