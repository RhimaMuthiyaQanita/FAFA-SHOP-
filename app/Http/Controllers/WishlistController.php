<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $query = Wishlist::with('product')
            ->where('user_id', auth()->id());

        if ($request->filled('sort')) {
            $query->when($request->sort === 'price_low',
                fn($q) => $q->whereHas('product', fn($p) => $p->orderBy('price')));
        }

        $wishlists = $query->paginate(10);
        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Product $product)
    {
        $userId = auth()->id();
        $exists = Wishlist::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($exists) {
            $exists->delete();
            $added = false;
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $product->id,
            ]);
            $added = true;
        }

        return response()->json(['added' => $added]);
    }
}
