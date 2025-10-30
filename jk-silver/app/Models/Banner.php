<?php

namespace App\Models;

use App\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory, SoftDeletes, HasUserTracking;

    protected $fillable = [
        'title',
        'subtitle',
        'image_path',
        'link_url',
        'position',
        'is_trashed',
    ];

    protected $casts = [
        'is_trashed' => 'boolean',
    ];

    /**
     * Get the full URL for the banner image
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

    protected static function booted(): void
    {
        static::deleting(function (Banner $banner) {
            $banner->is_trashed = true;
            $banner->saveQuietly();
        });
    }

    /**
     * Restore a soft-deleted banner
     */
    public function restore()
    {
        $this->is_trashed = false;
        $this->save();
        return parent::restore();
    }
}
