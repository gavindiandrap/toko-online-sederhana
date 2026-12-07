<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('catalog.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $totalAmount = $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);
        $defaultAddress = Auth::user()->address;

        return view('checkout.create', compact('cartItems', 'totalAmount', 'defaultAddress'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        try {
            $order = DB::transaction(function () use ($validated) {
                $cartItems = CartItem::where('user_id', Auth::id())->get();

                if ($cartItems->isEmpty()) {
                    throw new \RuntimeException('Keranjang belanja kosong.');
                }

                $totalAmount = 0;
                $preparedItems = [];

                foreach ($cartItems as $item) {
                    $product = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product || !$product->is_active) {
                        throw new \RuntimeException("Produk {$item->product?->name} tidak tersedia.");
                    }

                    if ($item->quantity > $product->stock) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).");
                    }

                    $subtotal = $product->price * $item->quantity;
                    $totalAmount += $subtotal;

                    $preparedItems[] = [
                        'product' => $product,
                        'quantity' => $item->quantity,
                        'price' => $product->price,
                    ];
                }

                $order = Order::create([
                    'order_code' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id' => Auth::id(),
                    'total_amount' => $totalAmount,
                    'shipping_address' => $validated['shipping_address'],
                    'status' => 'menunggu_pembayaran',
                ]);

                foreach ($preparedItems as $row) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $row['product']->id,
                        'quantity' => $row['quantity'],
                        'price' => $row['price'],
                    ]);

                    $row['product']->decrement('stock', $row['quantity']);
                }

                CartItem::where('user_id', Auth::id())->delete();

                return $order;
            });

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.');
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }
}