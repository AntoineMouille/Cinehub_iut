<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    use HasFactory;

    protected $table = 'film';

    protected $fillable = [
        'titre',
        'date_sortie',
        'synopsis',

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

    //Film peut avoir plusieur media
    public function medias() : HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function commentaire() : HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

}
