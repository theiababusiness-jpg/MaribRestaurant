<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug', 'title_ar', 'title_en', 'content_ar', 'content_en',
        'meta_title_ar', 'meta_title_en', 'meta_description_ar', 'meta_description_en',
        'is_published', 'show_in_footer', 'sort_order',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'show_in_footer' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeShowInFooter($query)
    {
        return $query->where('show_in_footer', true);
    }
}
