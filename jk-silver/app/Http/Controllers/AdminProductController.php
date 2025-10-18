<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')->orderBy('name')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'cover_image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? true);
        $product = Product::create($data);
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('products', 'public');
            $product->images()->create([
                'image_url' => $path,
                'is_cover' => true,
                'display_order' => 0,
            ]);
            // Also set in main product table for backward compatibility
            $product->update(['image_url' => $path]);
        }
        
        // Handle gallery images upload (up to 5)
        if ($request->hasFile('gallery_images')) {
            $galleryImages = array_slice($request->file('gallery_images'), 0, 5);
            foreach ($galleryImages as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image_url' => $path,
                    'is_cover' => false,
                    'display_order' => $index + 1,
                ]);
            }
        }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error creating product: ' . $e->getMessage());
        }
        
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        try {
            $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,' . $product->id],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'exists:product_images,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? $product->is_active);
        $product->update($data);
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover image
            $oldCover = $product->images()->where('is_cover', true)->first();
            if ($oldCover) {
                if (Storage::disk('public')->exists($oldCover->image_url)) {
                    Storage::disk('public')->delete($oldCover->image_url);
                }
                $oldCover->delete();
            }
            
            $path = $request->file('cover_image')->store('products', 'public');
            $product->images()->create([
                'image_url' => $path,
                'is_cover' => true,
                'display_order' => 0,
            ]);
            // Update main product table for backward compatibility
            $product->update(['image_url' => $path]);
        }
        
        // Handle gallery images deletion
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = ProductImage::where('id', $imageId)
                    ->where('product_id', $product->id)
                    ->where('is_cover', false)
                    ->first();
                if ($image) {
                    if (Storage::disk('public')->exists($image->image_url)) {
                        Storage::disk('public')->delete($image->image_url);
                    }
                    $image->delete();
                }
            }
        }
        
        // Handle new gallery images upload
        if ($request->hasFile('gallery_images')) {
            $currentGalleryCount = $product->galleryImages()->count();
            $remainingSlots = 5 - $currentGalleryCount;
            
            if ($remainingSlots > 0) {
                $galleryImages = array_slice($request->file('gallery_images'), 0, $remainingSlots);
                $maxOrder = $product->galleryImages()->max('display_order') ?? 0;
                
                foreach ($galleryImages as $index => $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'image_url' => $path,
                        'is_cover' => false,
                        'display_order' => $maxOrder + $index + 1,
                    ]);
                }
            }
        }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error updating product: ' . $e->getMessage());
        }
        
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            // Delete all associated product images
            foreach ($product->images as $image) {
                if (Storage::disk('public')->exists($image->image_url)) {
                    Storage::disk('public')->delete($image->image_url);
                }
            }
            
            // Delete the old main image if it exists
            if ($product->image_url && Storage::disk('public')->exists($product->image_url)) {
                Storage::disk('public')->delete($product->image_url);
            }
            
            $product->delete();
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
        
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
