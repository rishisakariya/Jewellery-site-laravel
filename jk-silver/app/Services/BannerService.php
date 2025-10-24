<?php

namespace App\Services;

use App\Models\Banner;
use App\Repositories\BannerRepository;
use Illuminate\Support\Facades\Storage;

class BannerService
{
    protected BannerRepository $bannerRepository;

    public function __construct(BannerRepository $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    /**
     * Get all banners
     */
    public function getAllBanners(int $perPage = 15)
    {
        return $this->bannerRepository->getAllOrdered($perPage);
    }

    /**
     * Get active banners
     */
    public function getActiveBanners(int $limit = null)
    {
        return $this->bannerRepository->getActiveBanners($limit);
    }

    /**
     * Create a new banner
     */
    public function createBanner(array $data, $image): Banner
    {
        $path = $image->store('banners', 'public');

        return $this->bannerRepository->create([
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'image_path' => $path,
            'link_url' => $data['link_url'] ?? null,
            'is_active' => (bool)($data['is_active'] ?? true),
            'position' => $data['position'] ?? 0,
        ]);
    }

    /**
     * Update a banner
     */
    public function updateBanner(Banner $banner, array $data, $image = null): bool
    {
        if ($image) {
            // Delete old image if exists
            if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $banner->image_path = $image->store('banners', 'public');
        }

        $banner->title = $data['title'] ?? $banner->title;
        $banner->subtitle = $data['subtitle'] ?? $banner->subtitle;
        $banner->link_url = $data['link_url'] ?? $banner->link_url;
        $banner->is_active = (bool)($data['is_active'] ?? $banner->is_active);
        $banner->position = $data['position'] ?? $banner->position;

        return $banner->save();
    }

    /**
     * Delete a banner
     */
    public function deleteBanner(Banner $banner): bool
    {
        // Delete associated image if exists
        if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
            Storage::disk('public')->delete($banner->image_path);
        }

        return $this->bannerRepository->delete($banner);
    }
}
