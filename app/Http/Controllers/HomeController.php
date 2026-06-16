<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $bestsellers = Product::active()->bestseller()->take(4)->get();
        $categories  = Category::with('products')->get();

        return view('home', compact('bestsellers', 'categories'));
    }

    public function informasi()
    {
        return view('informasi');
    }

    public function bantuan()
    {
        return view('bantuan');
    }
}
