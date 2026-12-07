@extends('layouts.app')

@section('title', 'Checkout - Toko Online Sederhana')

@section('content')
<h4 class="fw-bold mb-4">Checkout Pesanan</h4>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4">
            <h5 class="fw-bold mb-3">Alamat Pengiriman</h5>
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap Tujuan</label>
                    <textarea name="shipping_address" rows="4" class="form-control" required
                              placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, kode pos">{{ old('shipping_address', $defaultAddress) }}</textarea>
                </div>
                <button type="submit" class="btn btn-brand px-4 py-2">Buat Pesanan Sekarang</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4">
            <h5 class="fw-bold mb-3">Item Pesanan</h5>
            @foreach($cartItems as $item)
                <div class="d-flex justify-content-between small py-2 border-bottom">
                    <div>
                        <div class="fw-semibold">{{ $item->product->name }}</div>
                        <span class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</span>
                    </div>
                    <span class="fw-semibold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="d-flex justify-content-between pt-3">
                <span class="fw-bold">Total</span>
                <span class="fw-bold fs-5 text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection