<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Mail\OrderReceiptMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $itemSubtotal = $product->price * $quantity;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $itemSubtotal
                ];
                $subtotal += $itemSubtotal;
            }
        }

        $tax = $subtotal * 0.08; // 8% tax
        $total = $subtotal + $tax;

        return view('frontend.checkout.index', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email|max:255',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|in:bank_transfer',
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong!');
        }

        DB::beginTransaction();

        try {
            $subtotal   = 0;
            $orderItems = [];

            foreach ($cart as $productId => $quantity) {
                $product = Product::find($productId);
                if (!$product) {
                    throw new \Exception("Produk tidak ditemukan.");
                }
                if ($product->stock < $quantity) {
                    throw new \Exception("Stok produk \"{$product->name}\" tidak mencukupi.");
                }

                $itemSubtotal = $product->price * $quantity;
                $subtotal    += $itemSubtotal;

                $orderItems[] = [
                    'product'  => $product,
                    'quantity' => $quantity,
                    'price'    => $product->price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $tax   = $subtotal * 0.08;
            $total = $subtotal + $tax;

            // Simulate successful payment
            $paymentResult = ['success' => true];
            if (!$paymentResult['success']) {
                throw new \Exception('Pembayaran gagal.');
            }

            // Create order
            $order = Order::create([
                'customer_name'    => $validated['customer_name'],
                'customer_email'   => $validated['customer_email'],
                'customer_phone'   => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'subtotal'         => $subtotal,
                'tax'              => $tax,
                'total'            => $total,
                'status'           => 'pending',
                'notes'            => 'Payment method: ' . $validated['payment_method'],
            ]);

            // Create order items and decrement stock
            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'subtotal'   => $item['subtotal'],
                ]);
                $item['product']->decrement('stock', $item['quantity']);
            }

            // Clear cart BEFORE commit so session is clean
            Session::forget('cart');

            DB::commit();

            // Send email AFTER commit — failure here won't roll back the order
            try {
                Mail::to($validated['customer_email'])->send(new OrderReceiptMail($order));
            } catch (\Exception $mailEx) {
                \Log::warning("Receipt email failed for {$order->order_number}: " . $mailEx->getMessage());
            }

            return redirect()->route('checkout.success', $order->order_number)
                ->with('success', 'Pesanan berhasil dibuat! Tanda terima telah dikirim ke email Anda.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pesanan gagal: ' . $e->getMessage());
        }
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items.product')
            ->firstOrFail();

        return view('frontend.checkout.success', compact('order'));
    }
}