<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Platform;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
   // OrderController.php
public function index(Request $request)
{
    $platformId = $request->get('platform_id');

    $orders = Order::with(['product', 'platform'])
        ->when($platformId, function ($query) use ($platformId) {
            $query->where('platform_id', $platformId);
        })
        ->get();

    $platforms = Platform::all();
    $products = Product::all();

    return view('orders', compact('orders', 'platforms', 'platformId', 'products'));
}



public function store(Request $request)
{
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'platform_id' => 'required|exists:platforms,id',
        'quantity' => 'required|integer|min:1',
    ]);

    
    $product = Product::findOrFail($validated['product_id']);
    
    if ($product->stock < $validated['quantity']) {
        return response()->json([
            'success' => false,
            'message' => 'Stock available is only ' . $product->stock . ', you cannot order more than this.'
        ], 422); 
    }

    $validated['status'] = 'fulfilled';

    $order = Order::create($validated);

    $product->stock -= $validated['quantity'];
    $product->save();

    $order->load('product', 'platform');

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'product_name' => $order->product->productname,
                'platform_name' => $order->platform->name,
                'quantity' => $order->quantity,
                'status' => $order->status,
                'created_at' => $order->created_at->format('M d, h:i A'),
            ],
        ]);
    }

    return redirect()->route('orders.index')->with('success', 'Order created successfully.');
}


public function show(Order $order)
{
    $order->load('product', 'platform');
    return response()->json([
        'id' => $order->id,
        'product_id' => $order->product_id,
        'product_name' => $order->product->productname ?? '',
        'platform_id' => $order->platform_id,
        'platform_name' => $order->platform->name ?? '',
        'quantity' => $order->quantity,
        'product_stock' => $order->product->stock,  
        'status' => $order->status,
        'created_at' => $order->created_at->format('M d, h:i A'),
    ]);
}


   
public function update(Request $request, $id)
{
    $request->validate([
        'quantity' => 'required|integer|min:1',
    ]);

    $order = Order::findOrFail($id);
    $product = Product::findOrFail($order->product_id);

    $oldQuantity = $order->quantity; // पुराना order quantity
    $enteredQuantity = $request->quantity; // जो user ने form में डाला

    // Final quantity = पुरानी quantity - entered quantity
    $finalQuantity = $oldQuantity - $enteredQuantity;

    if ($finalQuantity < 0) {
        return response()->json([
            'message' => 'Quantity negative नहीं हो सकती।'
        ], 422);
    }

    // Stock adjustment
    if ($enteredQuantity > 0) {
        // अगर quantity कम कर रहे हैं तो stock बढ़ेगा
        $increaseStock = $enteredQuantity;
        $product->stock += $increaseStock;
    } else {
        // अगर quantity बढ़ा रहे हैं तो stock घटेगा
        $decreaseStock = abs($enteredQuantity);
        if ($product->stock < $decreaseStock) {
            return response()->json([
                'message' => 'Stock available nahi hai. Abhi ke liye available stock: ' . $product->stock
            ], 422);
        }
        $product->stock -= $decreaseStock;
    }

    $product->save();

    // Order quantity update
    $order->quantity = $finalQuantity;
    $order->save();

    return response()->json([
        'order' => [
            'id' => $order->id,
            'product_name' => $product->productname,
            'platform_name' => $order->platform->name ?? '',
            'quantity' => $order->quantity,
            'status' => $order->status,
            'created_at' => $order->created_at->format('M d, h:i A'),
        ]
    ]);
}


    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
