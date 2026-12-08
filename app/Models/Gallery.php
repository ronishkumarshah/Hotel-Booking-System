<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'cover_image',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($gallery) {
            $gallery->slug = Str::slug($gallery->name);
        });
        
        static::updating(function ($gallery) {
            if ($gallery->isDirty('name')) {
                $gallery->slug = Str::slug($gallery->name);
            }
        });
    }

    public function images()
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
