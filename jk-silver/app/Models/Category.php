<?php

namespace App\Models;

use App\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes, HasUserTracking;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'is_trashed',
    ];

    protected $casts = [
        'is_trashed' => 'boolean',
    ];

    /**
     * Get the full URL for the category image
     * Automatically converts stored path to full URL
     * Handles both relative paths (stored in DB) and external URLs
     */
    public function getImageUrlAttribute(): string
    {
        if (!$this->image_path) {
            return '';
        }
        
        // If already a full URL (http/https), return as is
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }
        
        // Return the asset URL with storage path
        return asset('storage/' . $this->image_path);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (empty($category->slug) && !empty($category->name)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::deleting(function (Category $category) {
            $category->is_trashed = true;
            $category->saveQuietly();
        });
    }

    /**
     * Restore a soft-deleted category
     */
    public function restore()
    {
        $this->is_trashed = false;
        $this->save();
        return parent::restore();
    }
}


