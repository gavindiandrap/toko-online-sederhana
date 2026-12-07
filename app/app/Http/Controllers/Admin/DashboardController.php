<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingVerifications = Order::where('status', 'menunggu_verifikasi')->count();
        $totalRevenue = Order::whereIn('status', ['diproses', 'dikirim', 'selesai'])->sum('total_amount');

        $recentOrders = Order::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'pendingVerifications',
            'totalRevenue',
            'recentOrders'
        ));
    }
}