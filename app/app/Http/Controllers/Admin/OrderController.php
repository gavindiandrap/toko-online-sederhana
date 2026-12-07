<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['user', 'payment'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payment']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:menunggu_pembayaran,menunggu_verifikasi,diproses,dikirim,selesai,dibatalkan',
            ],
            'admin_note' => ['nullable', 'string', 'max:300'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $oldStatus = $order->status;
            $newStatus = $validated['status'];

            // Kembalikan stok jika pesanan dibatalkan dan sebelumnya bukan dibatalkan
            if ($newStatus === 'dibatalkan' && $oldStatus !== 'dibatalkan') {
                $order->load('items');
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }

            if ($order->payment) {
                if (in_array($newStatus, ['diproses', 'dikirim', 'selesai'])) {
                    $order->payment->update([
                        'status' => 'verified',
                        'admin_note' => $validated['admin_note'] ?? $order->payment->admin_note,
                        'verified_at' => now(),
                    ]);
                } elseif ($newStatus === 'menunggu_pembayaran' && $order->payment->status === 'pending') {
                    $order->payment->update([
                        'status' => 'rejected',
                        'admin_note' => $validated['admin_note'] ?? 'Bukti pembayaran belum sesuai, silakan unggah ulang.',
                    ]);
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function report(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());
        $status = $request->input('status');

        $orders = Order::with(['user', 'items.product'])
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $validRevenue = $orders
            ->whereIn('status', ['diproses', 'dikirim', 'selesai'])
            ->sum('total_amount');

        return view('admin.orders.report', compact('orders', 'from', 'to', 'status', 'validRevenue'));
    }
}