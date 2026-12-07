@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('orders.index') }}" class="text-decoration-none small">&larr; Kembali ke Riwayat Pesanan</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="fw-bold mb-1">{{ $order->order_code }}</h4>
                    <small class="text-muted">Dibuat pada {{ $order->created_at->format('d M Y H:i') }}</small>
                </div>
                <span class="badge rounded-pill text-bg-primary px-3 py-2">
                    {{ str_replace('_', ' ', $order->status) }}
                </span>
            </div>

            <p class="small mb-3"><strong>Alamat Pengiriman:</strong><br>{{ $order->shipping_address }}</p>

            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product?->name ?? 'Produk' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total Tagihan</th>
                        <th class="text-end text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4">
            <h5 class="fw-bold mb-2">Konfirmasi Pembayaran</h5>
            <p class="small text-muted">
                Transfer ke <strong>BCA 1234567890 a.n. Toko Sederhana</strong> sebesar
                <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>.
            </p>

            @if($order->payment)
                <div class="alert alert-light border small mb-3">
                    <div><strong>Metode:</strong> {{ $order->payment->payment_method }}</div>
                    <div><strong>Pengirim:</strong> {{ $order->payment->sender_name }}</div>
                    <div><strong>Nominal:</strong> Rp {{ number_format($order->payment->amount_paid, 0, ',', '.') }}</div>
                    <div><strong>Status Verifikasi:</strong> {{ $order->payment->status }}</div>
                    @if($order->payment->admin_note)
                        <div class="text-danger mt-1"><strong>Catatan Admin:</strong> {{ $order->payment->admin_note }}</div>
                    @endif
                </div>
            @endif

            @if($order->status === 'menunggu_pembayaran' || $order->payment?->status === 'rejected')
                <form action="{{ route('orders.confirm-payment', $order) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                            <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Pengirim</label>
                        <input type="text" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal Dibayar (Rp)</label>
                        <input type="number" name="amount_paid" value="{{ old('amount_paid', (int) $order->total_amount) }}"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bukti Transfer (JPG/PNG/WEBP, maks 2MB)</label>
                        <input type="file" name="proof_image" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-brand w-100 py-2">Kirim Bukti Pembayaran</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection