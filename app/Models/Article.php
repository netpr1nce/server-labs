<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'title',
        'preview_image',
        'full_image',
        'short_description',
        'description',
    ];
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }   
}