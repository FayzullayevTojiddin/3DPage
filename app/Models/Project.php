<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'short_description',
        'description',
        'is_active',
        'image',
        'photos',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
