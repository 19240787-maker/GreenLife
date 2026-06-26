<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::with('category')->find($productId);
            if ($product) {
                $subtotal = $product->price * $quantity;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
                $total += $subtotal;
            }
        }

        return view('frontend.cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        $product = Product::find($productId);
        
        if (!$product || !$product->is_active || $product->stock < $quantity) {
            return redirect()->back()->with('error', 'Produk tidak tersedia atau stok tidak mencukupi.');
        }

        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            $newQuantity = $cart[$productId] + $quantity;
            if ($newQuantity > $product->stock) {
                return redirect()->back()->with('error', 'Stok yang tersedia tidak mencukupi.');
            }
            $cart[$productId] = $newQuantity;
        } else {
            $cart[$productId] = $quantity;
        }

        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');

        if ($quantity <= 0) {
            return $this->remove($request);
        }

        $product = Product::find($productId);
        
        if (!$product || $quantity > $product->stock) {
            return redirect()->back()->with('error', 'Jumlah tidak valid atau stok tidak mencukupi.');
        }

        $cart = Session::get('cart', []);
        $cart[$productId] = $quantity;
        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function remove(Request $request)
    {
        $productId = $request->input('product_id');
        $cart = Session::get('cart', []);
        
        unset($cart[$productId]);
        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    public function clear()
    {
        Session::forget('cart');
        return redirect()->back()->with('success', 'Keranjang berhasil dikosongkan!');
    }

    public function getCartCount()
    {
        $cart = Session::get('cart', []);
        $count = array_sum($cart);
        return response()->json($count);
    }
}