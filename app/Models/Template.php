<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    /** @use HasFactory<\Database\Factories\TemplateFactory> */
    use HasFactory;

        protected $fillable = [
        'name', 'slug', 'category', 'preview_image',
        'path', 'description', 'is_active'
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(SiteProject::class);
    }
}
