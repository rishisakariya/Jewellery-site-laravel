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
            ->where('is_trashed', false)
            ->orderBy('position')
            ->orderBy('id')
            ->paginate($perPage);
    }

    /**
     * Get banners with optional limit
     */
    public function getBanners(?int $limit = null)
    {
        $query = $this->model
            ->where('is_trashed', false)
            ->orderBy('position')
            ->orderBy('id');

        if ($limit) {
            $query->take($limit);
        }

        return $query->get();
    }

    /**
     * Get trashed banners
     */
    public function getTrashedBanners(int $perPage = 15)
    {
        return $this->model
            ->onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }


    /**
     * Update banner position
     */
    public function updatePosition(Banner $banner, int $position)
    {
        return $banner->update(['position' => $position]);
    }

    /**
     * Get filtered banners
     */
    public function getFilteredBanners(array $filters, int $perPage = 15)
    {
        $query = $this->model->where('is_trashed', false);

        // Search filter
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%');
            });
        }

        // Position filter
        if (!empty($filters['position']) && is_numeric($filters['position'])) {
            $query->where('position', $filters['position']);
        }

        return $query->orderBy('position')
                    ->orderBy('id')
                    ->paginate($perPage);
    }
}
