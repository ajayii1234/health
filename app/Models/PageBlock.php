<?php

namespace App\Models;

use App\Support\Cms;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageBlock extends Model
{
    public const TYPES = [
        'text' => 'Short text (single line)',
        'textarea' => 'Paragraph (line breaks preserved)',
        'html' => 'Rich text / HTML',
        'image' => 'Image (upload or full URL)',
    ];

    protected $fillable = [
        'page_id',
        'key',
        'label',
        'type',
        'group',
        'value',
        'sort_order',
        'is_custom',
    ];

    protected $casts = [
        'is_custom' => 'boolean',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cms::flush());
        static::deleted(fn () => Cms::flush());
    }
}
