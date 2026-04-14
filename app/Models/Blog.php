<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'content',
        'schema_tag',
        'meta_title',        // Naya column
        'meta_description',
    ];

    /**
     * Scope: Order by latest posts
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Accessor: Professional way to get full image URL
     * Usage in Blade: {{ $blog->blog_image }}
     */
    public function getBlogImageAttribute(): string
    {
        $path = 'uploads/blogs/' . $this->image;
        return ($this->image && file_exists(public_path($path)))
            ? asset($path)
            : asset('uploads/no-image.png'); // Fallback image
    }
}
