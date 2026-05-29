<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Humor extends Model
{
    protected $fillable = [
        'nome',
        'emocao'
    ];
}