<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    protected $fillable = [
        'code',
        'slug',
        'name',
        'category',
        'short_description',
        'description',
        'uses',
        'applications',
        'specifications',
        'image_path',
        'technical_sheet_path',
        'seo_title',
        'meta_description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'applications' => 'array',
            'specifications' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
