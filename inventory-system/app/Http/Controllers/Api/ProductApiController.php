<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 12);
        $products = Product::with('category')
            ->where('quantity', '>', 0)
            ->paginate($perPage);
        
        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with('category')->find($id);
        
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        
        // Get related products
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->where('quantity', '>', 0)
            ->take(4)
            ->get();
        
        return response()->json([
            'product' => $product,
            'related_products' => $relatedProducts
        ]);
    }

    public function byCategory($categoryId)
    {
        $products = Product::with('category')
            ->where('category_id', $categoryId)
            ->where('quantity', '>', 0)
            ->paginate(12);
        
        return response()->json($products);
    }

    public function search($query)
    {
        $products = Product::with('category')
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->orWhere('sku', 'LIKE', "%{$query}%")
            ->where('quantity', '>', 0)
            ->paginate(12);
        
        return response()->json($products);
    }
}
