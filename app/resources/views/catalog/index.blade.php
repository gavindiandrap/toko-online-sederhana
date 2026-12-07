@extends('layouts.app')

@section('title', 'Katalog Produk - Toko Online Sederhana')

@section('content')
<div class="card-soft p-4 mb-4" style="background: linear-gradient(120deg, #ffffff 0%, #eef2ff 100%);">
    <div class="row align-items-center g-3">
        <div class="col-lg-7">
            <span class="badge rounded-pill text-bg-light border text-primary mb-2">Pilihan Kurasi Harian</span>
            <h2 class="fw-bold mb-2">Belanja kebutuhan harian jadi lebih simpel</h2>
            <p class="text-muted mb-0">Pilih produk favoritmu, masukkan ke keranjang, lalu konfirmasi pembayaran dengan mudah.</p>
        </div>
        <div class="col-lg-5">
            <form method="GET" action="{{ route('catalog.index') }}" class="d-flex gap-2">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk...">
                <button type="submit" class="btn btn-brand px-3">Cari</button>
            </form>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('catalog.index', request('search') ? ['search' => request('search')] : []) }}"
       class="btn btn-sm rounded-pill {{ !request('category') ? 'btn-brand' : 'btn-outline-secondary' }}">
        Semua Kategori
    </a>
    @foreach($categories as $category)
        <a href="{{ route('catalog.index', ['category' => $category->slug, 'search' => request('search')]) }}"
           class="btn btn-sm rounded-pill {{ request('category') === $category->slug ? 'btn-brand' : 'btn-outline-secondary' }}">
            {{ $category->name }}
        </a>
    @endforeach
</div>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-sm-6 col-lg-3">
            <div class="card-soft card-hover h-100 d-flex flex-column overflow-hidden">
                <a href="{{ route('catalog.show', $product->slug) }}" class="text-decoration-none">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                             class="w-100" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="w-100 d-flex align-items-center justify-content-center bg-light text-muted"
                             style="height: 180px;">
                            <span class="small">Tanpa Gambar</span>
                        </div>
                    @endif
                </a>

                <div class="p-3 d-flex flex-column flex-grow-1">
                    <span class="small text-primary fw-medium">{{ $product->category->name }}</span>
                    <a href="{{ route('catalog.show', $product->slug) }}" class="text-dark text-decoration-none fw-semibold mt-1">
                        {{ $product->name }}
                    </a>
                    <p class="text-muted small mt-1 mb-3 flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($product->description, 65) }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <div>
                            <div class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <div class="small text-muted">Stok: {{ $product->stock }}</div>
                        </div>
                        <a href="{{ route('catalog.show', $product->slug) }}" class="btn btn-outline-primary btn-sm rounded-3">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-soft p-5 text-center text-muted">
                Produk tidak ditemukan. Coba kata kunci atau kategori lain.
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection