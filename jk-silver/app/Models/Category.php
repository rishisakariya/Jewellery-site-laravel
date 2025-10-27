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


