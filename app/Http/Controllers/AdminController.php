<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function dashboard()
    {
        $orders = Order::with('items.product')
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'transit' => Order::where('status', 'transit')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'revenue' => Order::sum('total'),
        ];

        return view('admin.dashboard', compact('orders', 'stats'));
    }

    public function orders()
    {
        $search = request('search');
        $status = request('status');

        $query = Order::with('items.product');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        return view('admin.orders', compact('orders', 'search', 'status'));
    }

    public function edit(Order $order)
    {
        $order->load('items.product');
        return view('admin.order-edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,transit,delivered,cancelled',
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders')
            ->with('success', "Order #{$order->order_number} status updated to {$validated['status']}.");
    }

    public function exportCsv()
    {
        $orders = Order::with('items.product')->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="orders-export-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order #', 'Customer', 'Email', 'Status', 'Total', 'Items', 'City', 'Date']);

            foreach ($orders as $order) {
                $items = $order->items->map(fn($i) => $i->product->name . ' x' . $i->quantity)->implode('; ');
                fputcsv($handle, [
                    $order->order_number,
                    $order->customer_name,
                    $order->customer_email,
                    $order->status,
                    $order->total,
                    $items,
                    $order->shipping_city,
                    $order->created_at->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function imageForm(Product $product)
    {
        return view('admin.product-image', compact('product'));
    }

    public function uploadImage(Request $request, Product $product)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $path = $request->file('image')->store('products', 'public');
        $product->update(['image' => '/storage/' . $path]);

        return redirect()->route('admin.product.image', $product)
            ->with('success', 'Image updated successfully.');
    }

    public function logout()
    {
        return redirect()->route('admin.login')
            ->withCookie(cookie()->forget('admin_token'));
    }
}
