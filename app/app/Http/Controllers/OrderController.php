<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.product', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load(['items.product', 'payment']);

        return view('orders.show', compact('order'));
    }

    public function confirmPayment(Request $request, Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if (!in_array($order->status, ['menunggu_pembayaran']) && $order->payment?->status !== 'rejected') {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk status pesanan saat ini.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:60'],
            'sender_name' => ['required', 'string', 'max:100'],
            'amount_paid' => ['required', 'numeric', 'min:1'],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $order, $validated) {
            if ($order->payment?->proof_image) {
                Storage::disk('public')->delete($order->payment->proof_image);
            }

            $proofPath = $request->file('proof_image')->store('payments', 'public');

            $order->payment()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => $validated['payment_method'],
                    'sender_name' => $validated['sender_name'],
                    'amount_paid' => $validated['amount_paid'],
                    'proof_image' => $proofPath,
                    'status' => 'pending',
                    'admin_note' => null,
                    'verified_at' => null,
                ]
            );

            $order->update(['status' => 'menunggu_verifikasi']);
        });

        return back()->with('success', 'Konfirmasi pembayaran terkirim. Menunggu verifikasi admin.');
    }
}