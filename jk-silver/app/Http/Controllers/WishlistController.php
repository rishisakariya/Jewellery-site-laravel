<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display the wishlist.
     */
    public function index()
    {
        $wishlistItems = Wishlist::with('product.category')
            ->where('user_id', Auth::id())
            ->get();

        return view('user.wishlist.index', compact('wishlistItems'));
    }

    /**
     * Toggle wishlist item (add/remove).
     */
    public function toggle(Request $request, $slug)
    {
        $user = Auth::user();
        
        if (!$user) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to add items to wishlist.'
                ], 401);
            }
            return back()->with('error', 'Please login to add items to wishlist.');
        }

        // Find product by slug
        $product = Product::where('slug', $slug)->firstOrFail();

        $wishlistItem = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($wishlistItem) {
            // Remove from wishlist
            $wishlistItem->delete();
            $isLiked = false;
            $message = 'Removed from wishlist';
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
            $isLiked = true;
            $message = 'Added to wishlist';
        }

        $wishlistCount = Wishlist::where('user_id', $user->id)->count();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'is_liked' => $isLiked,
                'message' => $message,
                'wishlist_count' => $wishlistCount
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Remove item from wishlist.
     */
    public function remove(Request $request, $id)
    {
        $wishlistItem = Wishlist::findOrFail($id);
        
        // Check if the wishlist item belongs to the authenticated user
        if ($wishlistItem->user_id !== Auth::id()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }
            abort(403, 'Unauthorized action.');
        }
        
        $wishlistItem->delete();
        
        $wishlistCount = Wishlist::where('user_id', Auth::id())->count();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Removed from wishlist',
                'wishlist_count' => $wishlistCount
            ]);
        }

        return back()->with('success', 'Removed from wishlist');
    }
}
