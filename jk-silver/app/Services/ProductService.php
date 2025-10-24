<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    protected ProductRepository $productRepository;
    protected CategoryRepository $categoryRepository;

    public function __construct(
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository
    ) {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Get all products with category
     */
    public function getAllProducts(int $perPage = 15)
    {
        return $this->productRepository->getAllWithCategory($perPage);
    }

    /**
     * Get product by slug
     */
    public function getProductBySlug(string $slug): ?Product
    {
        return $this->productRepository->findBySlug($slug);
    }

    /**
     * Create a new product
     */
    public function createProduct(array $data, $coverImage = null, $galleryImages = []): Product
    {
        $data['is_active'] = (bool)($data['is_active'] ?? true);
        $product = $this->productRepository->create($data);

        // Handle cover image upload
        if ($coverImage) {
            $path = $coverImage->store('products', 'public');
            $product->images()->create([
                'image_url' => $path,
                'is_cover' => true,
                'display_order' => 0,
            ]);
            $product->update(['image_url' => $path]);
        }

        // Handle gallery images upload (up to 5)
        if (!empty($galleryImages)) {
            $galleryImages = array_slice($galleryImages, 0, 5);
            foreach ($galleryImages as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image_url' => $path,
                    'is_cover' => false,
                    'display_order' => $index + 1,
                ]);
            }
        }

        return $product;
    }

    /**
     * Update a product
     */
    public function updateProduct(Product $product, array $data, $coverImage = null, $galleryImages = [], array $deleteImages = []): bool
    {
        $data['is_active'] = (bool)($data['is_active'] ?? $product->is_active);

        // Handle image deletions
        if (!empty($deleteImages)) {
            foreach ($deleteImages as $imageId) {
                $image = $product->images()->find($imageId);
                if ($image) {
                    Storage::disk('public')->delete($image->image_url);
                    $image->delete();
                }
            }
        }

        // Handle new cover image
        if ($coverImage) {
            $oldCoverImage = $product->images()->where('is_cover', true)->first();
            if ($oldCoverImage) {
                Storage::disk('public')->delete($oldCoverImage->image_url);
                $oldCoverImage->delete();
            }

            $path = $coverImage->store('products', 'public');
            $product->images()->create([
                'image_url' => $path,
                'is_cover' => true,
                'display_order' => 0,
            ]);
            $data['image_url'] = $path;
        }

        // Handle new gallery images
        if (!empty($galleryImages)) {
            $currentGalleryCount = $product->images()->where('is_cover', false)->count();
            $remainingSlots = 5 - $currentGalleryCount;
            
            if ($remainingSlots > 0) {
                $galleryImages = array_slice($galleryImages, 0, $remainingSlots);
                $nextOrder = $product->images()->max('display_order') + 1;
                
                foreach ($galleryImages as $index => $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'image_url' => $path,
                        'is_cover' => false,
                        'display_order' => $nextOrder + $index,
                    ]);
                }
            }
        }

        return $this->productRepository->update($product, $data);
    }

    /**
     * Delete a product
     */
    public function deleteProduct(Product $product): bool
    {
        // Delete all associated images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_url);
            $image->delete();
        }

        return $this->productRepository->delete($product);
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(int $categoryId, int $perPage = 15)
    {
        return $this->productRepository->getByCategory($categoryId, $perPage);
    }

    /**
     * Get active products
     */
    public function getActiveProducts()
    {
        return $this->productRepository->getActiveProducts();
    }
}
