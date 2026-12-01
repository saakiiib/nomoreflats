<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePage extends Model
{
    protected $fillable = [
        'slug', 'title', 'icon', 'short_description', 'details', 'image', 'image_alt',
        'meta_title', 'meta_description', 'sort_order', 'is_active', 'indexable',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'indexable' => 'boolean',
        'sort_order' => 'integer',
    ];
}
