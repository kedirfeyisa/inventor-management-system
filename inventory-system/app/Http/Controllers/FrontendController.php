<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class FrontendController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('quantity', '>', 0)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();
        
        $categories = Category::withCount('products')->get();
        
        return view('frontend.home', compact('featuredProducts', 'categories'));
    }

    public function shop()
    {
        $products = Product::where('quantity', '>', 0)
            ->with('category')
            ->paginate(12);
        
        $categories = Category::all();
        
        return view('frontend.shop', compact('products', 'categories'));
    }

    public function category($id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)
            ->where('quantity', '>', 0)
            ->paginate(12);
        
        return view('frontend.category', compact('category', 'products'));
    }

    public function product($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->where('quantity', '>', 0)
            ->take(4)
            ->get();
        
        return view('frontend.product', compact('product', 'relatedProducts'));
    }
}
