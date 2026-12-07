@extends('layouts.app')

@section('title', 'Laporan Pesanan - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Laporan Transaksi & Pesanan</h4>
    <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">Cetak Halaman</button>
</div>

<div class="card-soft p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Dari Tanggal</label>
            <input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Sampai Tanggal</label>
            <input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach(['menunggu_pembayaran','menunggu_verifikasi','diproses','dikirim','selesai','dibatalkan'] as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ str_replace('_', ' ', $st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-brand btn-sm w-100">Filter</button>
        </div>
    </form>
</div>

<div class="card-soft p-3">
    <div class="mb-3 small">
        <strong>Total Pendapatan (Diproses / Dikirim / Selesai):</strong>
        <span class="text-success fw-bold fs-6">Rp {{ number_format($validRevenue, 0, ',', '.') }}</span>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_code }}</td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ str_replace('_', ' ', $order->status) }}</td>
                        <td class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada data pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection