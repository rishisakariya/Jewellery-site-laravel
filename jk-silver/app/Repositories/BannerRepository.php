<?php

namespace App\Repositories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BannerRepository extends BaseRepository
{
    public function __construct(Banner $model)
    {
        parent::__construct($model);
    }

    /**
     * Get banners ordered by position
     */
    public function getAllOrdered(int $perPage = 15)
    {
        return $this->model
            ->orderBy('position')
            ->orderBy('id')
            ->paginate($perPage);
    }

    /**
     * Get active banners
     */
    public function getActiveBanners(int $limit = null)
    {
        $query = $this->model
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id');

        if ($limit) {
            $query->take($limit);
        }

        return $query->get();
    }

    /**
     * Update banner position
     */
    public function updatePosition(Banner $banner, int $position)
    {
        return $banner->update(['position' => $position]);
    }
}
