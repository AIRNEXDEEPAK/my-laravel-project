<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\ReturnModel; 
use App\Models\Product;
use App\Models\Platform;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'super_admin') {
            $message = 'Welcome Super Admin!';
        } else {
            $message = 'Welcome Editor!';
        }

        $today = Carbon::today();

        // Orders - quantity का total
        $todayOrders = Order::whereDate('created_at', $today)->sum('quantity');
        $totalOrders = Order::sum('quantity');

        // Returns - quantity का total
        $todayReturns = ReturnModel::whereDate('created_at', $today)->sum('quantity');
        $pendingReturns = ReturnModel::where('status', 'pending')->sum('quantity');

        // Products
        $totalProducts = Product::count();

        // Platforms
        $totalPlatforms = Platform::count();

        return view('index', compact(
            'message',
            'todayOrders',
            'totalOrders',
            'todayReturns',
            'pendingReturns',
            'totalProducts',
            'totalPlatforms'
        ));
    }
}
