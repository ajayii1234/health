<?php

namespace App\Models;

use App\Support\Cms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A single photograph in the public equipment gallery.
 *
 * Items are managed from the admin area ("Gallery"), where the client adds the
 * equipment name, the category it belongs to, a short description and the
 * picture — either uploaded from their computer or linked with a full URL from
 * cloud storage.
 */
class GalleryItem extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * The stored value may be a relative path (upload or bundled image) or a
     * full URL to an object-storage bucket.
     */
    public function getImageUrlAttribute(): string
    {
        return Cms::imageUrl($this->image);
    }
}
