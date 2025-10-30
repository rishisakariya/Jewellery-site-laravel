<?php

namespace App\Models;

use App\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductImage extends Model
{
    use HasFactory, SoftDeletes, HasUserTracking;

    protected $fillable = [
        'product_id',
        'image_url',
        'is_cover',
        'display_order',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
    ];

    /**
     * Get the full URL for the image
     * Automatically converts stored path to full URL
     * Handles both relative paths (stored in DB) and external URLs
     */
    public function getImageUrlAttribute($value): string
    {
        if (!$value) {
            return '';
        }
        
        // If already a full URL (http/https), return as is
        if (str_starts_with($value, 'http')) {
            return $value;
        }
        
        // Return the asset URL with storage path (e.g., 'products/123_image.jpg' -> 'http://domain/storage/products/123_image.jpg')
        return asset('storage/' . $value);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
