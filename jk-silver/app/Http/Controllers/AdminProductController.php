<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\ProductService;
use App\Repositories\CategoryRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    protected ProductService $productService;
    protected CategoryRepository $categoryRepository;

    public function __construct(
        ProductService $productService,
        CategoryRepository $categoryRepository
    ) {
        $this->productService = $productService;
        $this->categoryRepository = $categoryRepository;
    }
    public function index(): View
    {
        $filters = [
            'search' => request('search'),
            'category' => request('category'),
            'stock' => request('stock')
        ];

        $products = $this->productService->getFilteredProducts($filters, 15);
        $categories = $this->categoryRepository->getAllOrdered();
        
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function trashed(): View
    {
        $products = $this->productService->getTrashedProducts(15);
        return view('admin.products.trashed', compact('products'));
    }

    public function create(): View
    {
        $categories = $this->categoryRepository->getAllOrdered();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        try {
            $this->productService->createProduct(
                $request->validated(),
                $request->file('cover_image'),
                $request->file('gallery_images', [])
            );
            
            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product created successfully!');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error creating product: ' . $e->getMessage());
        }
    }

    public function edit(Product $product): View
    {
        $categories = $this->categoryRepository->getAllOrdered();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        try {
            $this->productService->updateProduct(
                $product,
                $request->validated(),
                $request->file('cover_image'),
                $request->file('gallery_images', []),
                $request->input('delete_images', [])
            );
            
            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error updating product: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $this->productService->deleteProduct($product);
            
            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product moved to trash');
                
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $restored = $this->productService->restoreProduct($id);
            
            if ($restored) {
                return redirect()
                    ->route('admin.products.trashed')
                    ->with('success', 'Product restored successfully!');
            }
            
            return redirect()
                ->back()
                ->with('error', 'Product not found.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error restoring product: ' . $e->getMessage());
        }
    }
}
