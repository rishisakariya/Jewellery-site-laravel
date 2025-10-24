<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\BannerRepository;

class HomeService
{
    protected CategoryRepository $categoryRepository;
    protected ProductRepository $productRepository;
    protected BannerRepository $bannerRepository;

    public function __construct(
        CategoryRepository $categoryRepository,
        ProductRepository $productRepository,
        BannerRepository $bannerRepository
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->productRepository = $productRepository;
        $this->bannerRepository = $bannerRepository;
    }

    /**
     * Get home page data
     */
    public function getHomePageData(): array
    {
        $categories = $this->categoryRepository->getAllOrdered();
        
        $latestProducts = $this->productRepository
            ->getActiveProducts()
            ->sortByDesc('created_at')
            ->take(12);
        
        $banners = $this->bannerRepository->getActiveBanners(3);

        return [
            'categories' => $categories,
            'latestProducts' => $latestProducts,
            'banners' => $banners
        ];
    }
}
