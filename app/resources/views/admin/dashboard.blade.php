@extends('layouts.app')

@section('title', 'Dashboard Admin - Toko Online Sederhana')

@section('content')
<h4 class="fw-bold mb-4">Dashboard Admin</h4>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-soft p-3">
            <div class="small text-muted">Total Produk</div>
            <div class="fs-4 fw-bold mt-1">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-soft p-3">
            <div class="small text-muted">Total Pesanan</div>
            <div class="fs-4 fw-bold mt-1">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-soft p-3">
            <div class="small text-muted">Menunggu Verifikasi</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $pendingVerifications }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-soft p-3">
            <div class="small text-muted">Pendapatan (Diproses+)</div>
            <div class="fs-5 fw-bold text-success mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card-soft p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Pesanan Terbaru</h6>
        <a href="{{ route('admin.orders.index') }}" class="small text-decoration-none">Lihat semua &rarr;</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_code }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-light border">{{ str_replace('_', ' ', $order->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Kelola</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection