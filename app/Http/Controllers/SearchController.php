<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SearchHistory;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword   = $request->q;
        $products  = collect();
        $histories = collect();

        if (auth()->check()) {
            $histories = SearchHistory::where('user_id', auth()->id())
                ->latest()->take(6)->pluck('keyword');
        }

        if ($keyword) {
            if (auth()->check()) {
                SearchHistory::updateOrCreate(
                    ['user_id' => auth()->id(), 'keyword' => $keyword],
                    ['updated_at' => now()]
                );
            }

            $products = Product::active()
                ->with('category')
                ->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('description', 'like', "%{$keyword}%")
                      ->orWhere('material', 'like', "%{$keyword}%");
                })
                ->paginate(9)->withQueryString();
        }

        return view('search.index', compact('keyword', 'products', 'histories'));
    }
}
