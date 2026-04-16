<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'image',
        'meta_keywords',
        'meta_description',
        'status',           // if you have it
        'views',            // ← Add this
        // 'slug', etc.
    ];

    // Add this to automatically set default value
    protected $attributes = [
        'views' => 0,       // Default views = 0
        'status' => 1,      // Optional: default active status
    ];

    // Optional: Relationship
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
