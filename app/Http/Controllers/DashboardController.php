<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
class DashboardController extends Controller {
    public function index()
{
    return view('dashboard', [
        'total_customers' => \App\Models\Customer::count(),
        'pending_orders' => \App\Models\Order::where('status', 'pending')->count(),
        'low_stock' => \App\Models\Product::where('stock', '<', 10)->count(),
        'recent_orders' => \App\Models\Order::with('customer')->latest()->limit(5)->get()
    ]);
}
}