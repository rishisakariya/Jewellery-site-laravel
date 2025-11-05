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
     * Get filtered products
     */
    public function getFilteredProducts(array $filters, int $perPage = 15)
    {
        return $this->productRepository->getFilteredProducts($filters, $perPage);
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
        $product = $this->productRepository->create($data);

        // Handle cover image upload
        if ($coverImage) {
            // Generate timestamp-based filename
            $filename = time() . '_' . $coverImage->getClientOriginalName();
            $path = $coverImage->storeAs('products', $filename, 'public');
            
            $product->images()->create([
                'image_url' => $path,
                'is_cover' => true,
                'display_order' => 0,
            ]);
        }

        // Handle gallery images upload (up to 5)
        if (!empty($galleryImages)) {
            $galleryImages = array_slice($galleryImages, 0, 5);
            foreach ($galleryImages as $index => $image) {
                // Generate timestamp-based filename
                $filename = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                $path = $image->storeAs('products', $filename, 'public');
                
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

            // Generate timestamp-based filename
            $filename = time() . '_' . $coverImage->getClientOriginalName();
            $path = $coverImage->storeAs('products', $filename, 'public');
            
            $product->images()->create([
                'image_url' => $path,
                'is_cover' => true,
                'display_order' => 0,
            ]);
        }

        // Handle new gallery images
        if (!empty($galleryImages)) {
            $currentGalleryCount = $product->images()->where('is_cover', false)->count();
            $remainingSlots = 5 - $currentGalleryCount;
            
            if ($remainingSlots > 0) {
                $galleryImages = array_slice($galleryImages, 0, $remainingSlots);
                $nextOrder = $product->images()->max('display_order') + 1;
                
                foreach ($galleryImages as $index => $image) {
                    // Generate timestamp-based filename with unique ID
                    $filename = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                    $path = $image->storeAs('products', $filename, 'public');
                    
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
     * Delete a product (soft delete - keep images for restoration)
     */
    public function deleteProduct(Product $product): bool
    {
        // Don't delete images on soft delete - keep them for restoration
        return $this->productRepository->delete($product);
    }

    /**
     * Permanently delete a product and its images
     */
    public function forceDeleteProduct(Product $product): bool
    {
        // Delete all associated images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_url);
            $image->delete();
        }

        return $product->forceDelete();
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(int $categoryId, int $perPage = 15)
    {
        return $this->productRepository->getByCategory($categoryId, $perPage);
    }

    /**
     * Get all products for public display
     */
    public function getPublicProducts()
    {
        return $this->productRepository->getPublicProducts();
    }

    /**
     * Get trashed products
     */
    public function getTrashedProducts(int $perPage = 15)
    {
        return Product::onlyTrashed()
            ->with('category')
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Restore a soft-deleted product
     */
    public function restoreProduct(string $id): bool
    {
        $product = Product::withTrashed()->find($id);
        
        if (!$product) {
            return false;
        }

        return $product->restore();
    }

    /**
     * Search products by query
     */
    public function searchProducts(string $query)
    {
        return $this->productRepository->searchProducts($query);
    }
}
