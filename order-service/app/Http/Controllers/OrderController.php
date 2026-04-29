<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi user ke user-service
    $userResp = Http::get('http://localhost:8001/api/users/' . $request->user_id);
    if ($userResp->failed()) {
        return response()->json(['message' => 'User not found'], 404);
    }

    // 2. Validasi restaurant ke restaurant-service
    $restResp = Http::get('http://localhost:8002/api/restaurants/' . $request->restaurant_id);
    if ($restResp->failed()) {
        return response()->json(['message' => 'Restaurant not found'], 404);
    }

    // 3. Simpan order
    $order = Order::create([
        'user_id'       => $request->user_id,
        'restaurant_id' => $request->restaurant_id,
        'items'         => json_encode($request->items),
        'total_price'   => $request->total_price,
        'status'        => 'pending',
    ]);
    return response()->json($order, 201);
    }

}
