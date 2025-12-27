<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Participe extends Pivot
{

    use HasFactory;

    protected $table = 'participe';

    public $incrementing = false; // On est sur une vlé composé dans pas besoin

    protected $fillable = ['film_id', 'acteur_id', 'role', 'note'];
}
