<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = ['type', 'url', 'description', 'film_id'];


    public function film() : BelongsTo
    {
        return $this->belongsTo(Film::class); //UuN media appartient à un film
    }
}
