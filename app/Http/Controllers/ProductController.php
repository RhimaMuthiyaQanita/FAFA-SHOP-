<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function hijab(Request $request)
    {
        $query = Product::active()->byCategory('koleksi-hijab');
        $query = $this->applyFilters($query, $request);
        $products = $query->paginate(9);
        $category = Category::where('slug', 'koleksi-hijab')->firstOrFail();

        return view('products.index', compact('products', 'category'));
    }

    public function buket(Request $request)
    {
        $categories = Category::whereNotIn('slug', ['koleksi-hijab'])->get();
        $selectedCat = $request->category ?? null;

        $query = Product::active()
            ->with('category')
            ->whereHas('category', fn($c) => $c->where('slug', '!=', 'koleksi-hijab'));

        if ($selectedCat) {
            $query->whereHas('category', fn($c) => $c->where('slug', $selectedCat));
        }

        $query = $this->applyFilters($query, $request);
        $products = $query->paginate(9);

        return view('products.buket', compact('products', 'categories', 'selectedCat'));
    }

    public function bestseller(Request $request)
    {
        $query = Product::active()->bestseller();
        $query = $this->applyFilters($query, $request);
        $products = $query->paginate(9);

        return view('products.bestseller', compact('products'));
    }

    public function show(string $slug)
    {
        $product = Product::active()
            ->with(['variants', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $isWishlisted = false;
        if (auth()->check()) {
            $isWishlisted = DB::table('wishlists')
                ->where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('products.show', compact('product', 'related', 'isWishlisted'));
    }

    private function applyFilters($query, Request $request)
    {
        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_low'  => $query->orderBy('price'),
                'price_high' => $query->orderByDesc('price'),
                'newest'     => $query->latest(),
                default      => $query->orderBy('name'),
            };
        }

        if ($request->filled('size')) {
            $query->whereHas('variants', fn($v) => $v->where('size', $request->size));
        }

        return $query;
    }
}
