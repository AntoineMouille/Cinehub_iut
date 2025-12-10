<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $table = 'film';

    protected $fillable = [
        'title',
        'body',
        'media'  // ← Ajouter media
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getExcerptAttribute(): string
    {
        return substr(strip_tags($this->body ?? ''), 0, 150) . '...';
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('d M Y') : 'Non daté';
    }
}
