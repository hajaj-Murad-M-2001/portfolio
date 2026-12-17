<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'link',
        'github',
        'is_featured',
        'category',
        'technologies',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'technologies' => 'array',
    ];

    public function scopeOrdered($query)
    {
        return $query
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('created_at');
    }
}
