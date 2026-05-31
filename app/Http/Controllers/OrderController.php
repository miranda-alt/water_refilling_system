<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index()
    {
        $orders = Order::with(['customer', 'items.product'])->latest()->paginate(10);

        // Calculate total quantity for each order
        $orders->getCollection()->transform(function ($order) {
            $order->total_quantity = $order->items->sum('quantity');
            return $order;
        });

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'delivery_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $order = Order::create([
                    'customer_id' => $validated['customer_id'],
                    'delivery_date' => $validated['delivery_date'] ?? null,
                    'total_amount' => 0,
                    'notes' => $validated['notes'] ?? null,
                    'status' => 'pending', // default valid string
                ]);

                $totalAmount = 0;

                foreach ($validated['items'] as $item) {
                    $product = Product::findOrFail($item['product_id']);

                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Not enough stock for product: {$product->name}");
                    }

                    $subtotal = $product->price * $item['quantity'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->price,
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock', $item['quantity']);
                    $totalAmount += $subtotal;
                }

                $order->update(['total_amount' => $totalAmount]);
            });

            return redirect()->route('orders.index')->with('success', 'Order created successfully!');
        } catch (\Exception $e) {
            Log::error('Order creation failed: '.$e->getMessage());
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load(['customer', 'items.product']);
        $order->total_quantity = $order->items->sum('quantity');
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order)
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        $order->load('items.product');
        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    /**
     * Update the specified order in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'delivery_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $order->update([
                'status' => $validated['status'], // must be valid string
                'delivery_date' => $validated['delivery_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return redirect()->route('orders.show', $order->id)
                             ->with('success', 'Order updated successfully!');
        } catch (\Exception $e) {
            Log::error('Order update failed: '.$e->getMessage());
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy(Order $order)
    {
        try {
            // Optional: restore stock when deleting
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $order->delete();
            return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Order deletion failed: '.$e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}