<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartApiController extends Controller
{
    public function add(Request $request)
    {
        // Placeholder for cart functionality
        return response()->json([
            'message' => 'Cart functionality coming soon',
            'data' => $request->all()
        ]);
    }

    public function createOrder(Request $request)
    {
        // Placeholder for order functionality
        return response()->json([
            'message' => 'Order functionality coming soon',
            'data' => $request->all()
        ]);
    }
}
