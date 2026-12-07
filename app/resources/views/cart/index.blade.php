@extends('layouts.app')

@section('title', 'Keranjang Belanja - Toko Online Sederhana')

@section('content')
<h4 class="fw-bold mb-4">Keranjang Belanja</h4>

@if($cartItems->isEmpty())
    <div class="card-soft p-5 text-center">
        <p class="text-muted mb-3">Keranjang belanja kamu masih kosong.</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-brand">Mulai Belanja</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-soft p-3">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th style="width: 165px;">Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->product->name }}</div>
                                        <small class="text-muted">Stok: {{ $item->product->stock }}</small>
                                    </td>
                                    <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                   min="1" max="{{ $item->product->stock }}" class="form-control form-control-sm">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="fw-semibold">
                                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-soft p-4">
                <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Total Pembayaran</span>
                    <span class="fw-bold fs-5 text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout.create') }}" class="btn btn-brand w-100 py-2">Lanjut ke Checkout</a>
            </div>
        </div>
    </div>
@endif
@endsection