<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Faktur;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($product->quantity <= 0) {
            return redirect()->back()->with('error', 'Barang sudah habis, silakan tunggu hingga barang di-restock ulang');
        }

        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $request->product_id)
                        ->first();

        if ($cartItem) {
            if ($cartItem->quantity < $product->quantity) {
                $cartItem->quantity++;
                $cartItem->save();
            } else {
                return redirect()->back()->with('error', 'Tidak dapat menambahkan lebih banyak dari stok yang tersedia! Stok tersedia: ' . $product->quantity);
            }
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => 1
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
                        ->with('product')
                        ->get();

        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function remove($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('id', $id)
                        ->firstOrFail();

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('id', $id)
                        ->firstOrFail();

        if ($request->quantity > $cartItem->product->quantity) {
            return redirect()->back()->with('error', 'Tidak dapat melebihi stok yang tersedia! Stok tersedia: ' . $cartItem->product->quantity);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'address' => 'required|string|min:10',
            'kode_pos' => 'required|string|max:10'
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
                        ->with('product')
                        ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        // Check stock availability for all items
        foreach ($cartItems as $item) {
            if ($item->product->quantity < $item->quantity) {
                if ($item->product->quantity <= 0) {
                    return redirect()->route('cart.index')->with('error', 'Barang "' . $item->product->name . '" sudah habis, silakan tunggu hingga barang di-restock ulang');
                } else {
                    return redirect()->route('cart.index')->with('error', 'Stok barang "' . $item->product->name . '" tidak mencukupi! Stok tersedia: ' . $item->product->quantity . ', Anda memesan: ' . $item->quantity);
                }
            }
        }

        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        // Generate unique invoice number
        do {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(Auth::id(), 4, '0', STR_PAD_LEFT) . '-' . substr(microtime(true), -3);
        } while (Faktur::where('invoice_number', $invoiceNumber)->exists());

        // Create faktur for each item in cart
        foreach ($cartItems as $item) {
            Faktur::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => Auth::id(),
                'category_name' => $item->product->category->name ?? 'Uncategorized',
                'item_name' => $item->product->name,
                'total_bill' => $item->product->price * $item->quantity,
                'address' => $request->address,
                'kode_pos' => $request->kode_pos
            ]);

            // Update product stock
            $product = $item->product;
            $product->quantity -= $item->quantity;
            $product->save();
        }

        // Clear cart after successful checkout
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('cart.index')->with('success', 'Order placed successfully! Invoice: ' . $invoiceNumber);
    }
}
