<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Commentaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'note',
        'statut',
        'user_id',
        'film_id',
    ];

    //POur les clés étrangères
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); //BelongsTo pour dire qu'un commentaire appartient à un user
    }

    // Relation : Un commentaire appartient à un Film
    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);//BelongsTo pour dire qu'un commentaire appartient à un Film
    }
}
