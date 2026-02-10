<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product')->latest()->paginate(20);
        return view('stock-movements.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stock-movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        $product = Product::findOrFail($validated['product_id']);
        
        if ($validated['type'] === 'in') {
            $product->quantity += $validated['quantity'];
        } else {
            if ($product->quantity < $validated['quantity']) {
                return back()->withErrors(['quantity' => 'Insufficient stock']);
            }
            $product->quantity -= $validated['quantity'];
        }
        
        $product->save();
        StockMovement::create($validated);

        return redirect()->route('admin.stock-movements.index')->with('success', 'Stock movement recorded successfully');
    }
}
