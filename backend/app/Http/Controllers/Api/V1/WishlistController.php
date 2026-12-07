<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        return response()->json(['data' => $wishlist->load('items.product.primaryImage')]);
    }

    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        $exists   = WishlistItem::where('wishlist_id', $wishlist->id)->where('product_id', $request->product_id)->first();

        if ($exists) {
            $exists->delete();
            return response()->json(['message' => 'Removed from wishlist.', 'added' => false]);
        }

        WishlistItem::create(['wishlist_id' => $wishlist->id, 'product_id' => $request->product_id]);
        return response()->json(['message' => 'Added to wishlist.', 'added' => true], 201);
    }
}
