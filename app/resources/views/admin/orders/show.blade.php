@extends('layouts.app')

@section('title', 'Verifikasi Pesanan ' . $order->order_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.orders.index') }}" class="text-decoration-none small">&larr; Kembali ke Daftar Pesanan</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4">
            <h5 class="fw-bold mb-1">Order {{ $order->order_code }}</h5>
            <p class="small text-muted mb-3">Pelanggan: {{ $order->user->name }} ({{ $order->user->email }})</p>
            <p class="small"><strong>Alamat Pengiriman:</strong><br>{{ $order->shipping_address }}</p>

            <table class="table table-sm mt-3">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product?->name ?? 'Produk' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Total Pesanan</th>
                        <th class="text-end text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4 mb-4">
            <h6 class="fw-bold mb-3">Bukti Pembayaran</h6>
            @if($order->payment)
                <div class="small mb-3">
                    <div><strong>Metode:</strong> {{ $order->payment->payment_method }}</div>
                    <div><strong>Pengirim:</strong> {{ $order->payment->sender_name }}</div>
                    <div><strong>Nominal Dibayar:</strong> Rp {{ number_format($order->payment->amount_paid, 0, ',', '.') }}</div>
                    <div><strong>Status Bukti:</strong> {{ $order->payment->status }}</div>
                </div>
                <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Pembayaran"
                     class="img-fluid rounded-3 border" style="max-height: 260px;">
            @else
                <p class="text-muted small mb-0">Pelanggan belum mengunggah bukti pembayaran.</p>
            @endif
        </div>

        <div class="card-soft p-4">
            <h6 class="fw-bold mb-3">Perbarui Status Pesanan</h6>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Status Pesanan</label>
                    <select name="status" class="form-select" required>
                        @foreach(['menunggu_pembayaran','menunggu_verifikasi','diproses','dikirim','selesai','dibatalkan'] as $st)
                            <option value="{{ $st }}" @selected($order->status === $st)>{{ str_replace('_', ' ', $st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan Admin (Opsional)</label>
                    <input type="text" name="admin_note" value="{{ $order->payment?->admin_note }}" class="form-control">
                </div>
                <button type="submit" class="btn btn-brand w-100">Simpan Status</button>
            </form>
        </div>
    </div>
</div>
@endsection