<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Services\WishlistService;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    protected WishlistService $wishlistService;

    public function __construct(WishlistService $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }
    /**
     * Display the wishlist.
     */
    public function index()
    {
        $wishlistItems = $this->wishlistService->getUserWishlist(auth()->id());

        return view('user.wishlist.index', compact('wishlistItems'));
    }

    /**
     * Toggle wishlist item (add/remove).
     */
    public function toggle(Request $request, $slug)
    {
        if (!auth()->check()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to add items to wishlist.'
                ], 401);
            }
            return back()->with('error', 'Please login to add items to wishlist.');
        }

        $result = $this->wishlistService->toggleWishlist(auth()->id(), $slug);

        if (!$result['success']) {
            if ($request->ajax()) {
                return response()->json($result, 404);
            }
            return back()->with('error', $result['message']);
        }

        if ($request->ajax()) {
            return response()->json($result);
        }

        return back()->with('success', $result['message']);
    }

    /**
     * Remove item from wishlist.
     */
    public function remove(Request $request, $id)
    {
        $wishlistItem = Wishlist::findOrFail($id);
        
        // Check if the wishlist item belongs to the authenticated user
        if ($wishlistItem->user_id !== auth()->id()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }
            abort(403, 'Unauthorized action.');
        }
        
        $result = $this->wishlistService->removeFromWishlist($wishlistItem);

        if ($request->ajax()) {
            return response()->json($result);
        }

        return back()->with('success', $result['message']);
    }
}
