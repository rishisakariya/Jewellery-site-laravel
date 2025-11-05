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
     * Get filtered banners
     */
    public function getFilteredBanners(array $filters, int $perPage = 15)
    {
        return $this->bannerRepository->getFilteredBanners($filters, $perPage);
    }

    /**
     * Get trashed banners
     */
    public function getTrashedBanners(int $perPage = 15)
    {
        return $this->bannerRepository->getTrashedBanners($perPage);
    }


    /**
     * Create a new banner
     */
    public function createBanner(array $data, $image): Banner
    {
        // Generate timestamp-based filename
        $filename = time() . '_' . $image->getClientOriginalName();
        $path = $image->storeAs('banners', $filename, 'public');

        return $this->bannerRepository->create([
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'image_path' => $path,
            'link_url' => $data['link_url'] ?? null,
            'position' => $data['position'] ?? 0,
            'is_trashed' => false,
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
            // Generate timestamp-based filename
            $filename = time() . '_' . $image->getClientOriginalName();
            $banner->image_path = $image->storeAs('banners', $filename, 'public');
        }

        $banner->title = $data['title'] ?? $banner->title;
        $banner->subtitle = $data['subtitle'] ?? $banner->subtitle;
        $banner->link_url = $data['link_url'] ?? $banner->link_url;
        $banner->position = $data['position'] ?? $banner->position;

        return $banner->save();
    }

    /**
     * Delete a banner (soft delete - keep image for restoration)
     */
    public function deleteBanner(Banner $banner): bool
    {
        // Don't delete image on soft delete - keep it for restoration
        return $this->bannerRepository->delete($banner);
    }

    /**
     * Permanently delete a banner and its image
     */
    public function forceDeleteBanner(Banner $banner): bool
    {
        // Delete associated image if exists
        if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
            Storage::disk('public')->delete($banner->image_path);
        }

        return $banner->forceDelete();
    }

    /**
     * Restore a trashed banner
     */
    public function restoreBanner(string $id): bool
    {
        $banner = Banner::onlyTrashed()->find($id);
        
        if (!$banner) {
            return false;
        }

        return $banner->restore();
    }
}
