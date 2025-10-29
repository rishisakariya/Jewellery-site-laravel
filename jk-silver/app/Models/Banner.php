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
