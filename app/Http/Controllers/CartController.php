<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('session_id', session()->getId())
            ->get();

        $total = $cartItems->sum(function ($item) {
            $price = $item->product->sale_price ?? $item->product->price;
            return $price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'integer|min:1|max:99',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $existing = CartItem::where('session_id', session()->getId())
            ->where('product_id', $product->id)
            ->where('size', $validated['size'] ?? null)
            ->where('color', $validated['color'] ?? null)
            ->first();

        if ($existing) {
            $existing->increment('quantity', $validated['quantity'] ?? 1);
        } else {
            CartItem::create([
                'session_id' => session()->getId(),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'] ?? 1,
                'size' => $validated['size'] ?? null,
                'color' => $validated['color'] ?? null,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item added to cart!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => 'integer|min:1|max:99',
        ]);

        if ($cartItem->session_id !== session()->getId()) {
            abort(403);
        }

        $cartItem->update($validated);

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->session_id !== session()->getId()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }
}
