@extends('layouts.app')

@section('title', $product->name . ' - Toko Online Sederhana')

@section('content')
<div class="mb-3">
    <a href="{{ route('catalog.index') }}" class="text-decoration-none small">&larr; Kembali ke Katalog</a>
</div>

<div class="card-soft p-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                     class="img-fluid rounded-3 w-100" style="max-height: 360px; object-fit: cover;">
            @else
                <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-muted"
                     style="height: 300px;">
                    <span>Gambar belum tersedia</span>
                </div>
            @endif
        </div>

        <div class="col-md-7">
            <span class="badge rounded-pill text-bg-light border text-primary mb-2">{{ $product->category->name }}</span>
            <h3 class="fw-bold">{{ $product->name }}</h3>
            <h4 class="text-primary fw-bold my-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
            <p class="text-muted">{{ $product->description }}</p>
            <p class="small mb-4"><strong>Ketersediaan stok:</strong> {{ $product->stock }} unit</p>

            @auth
                @if(auth()->user()->role === 'pelanggan')
                    @if($product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST" class="d-flex align-items-center gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="form-control" style="width: 90px;" required>
                            <button type="submit" class="btn btn-brand px-4 py-2">+ Masukkan Keranjang</button>
                        </form>
                    @else
                        <button class="btn btn-secondary rounded-3" disabled>Stok Habis</button>
                    @endif
                @else
                    <div class="alert alert-info small mb-0">Kamu sedang login sebagai Admin.</div>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-brand px-4 py-2">Masuk untuk Membeli</a>
            @endauth
        </div>
    </div>
</div>
@endsection