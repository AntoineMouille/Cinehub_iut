<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $table = 'film';

    protected $fillable = [
        'titre',
        'date_sortie',
        'synopsis',
        'media',
        'duree',
        'note',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'date_sortie' => 'date',
        'note' => 'float',
        'duree' => 'integer',
    ];
}
