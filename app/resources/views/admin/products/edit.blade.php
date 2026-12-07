@extends('layouts.app')

@section('title', 'Edit Produk - Admin')

@section('content')
<h4 class="fw-bold mb-4">Edit Produk: {{ $product->name }}</h4>

<div class="card-soft p-4">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', (int) $product->price) }}" min="100" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Produk</label>
            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Gambar Produk (Opsional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="" class="mt-2 rounded-3" style="height: 90px;">
            @endif
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                   @checked(old('is_active', $product->is_active))>
            <label class="form-check-label" for="is_active">Tampilkan produk di katalog</label>
        </div>

        <button type="submit" class="btn btn-brand px-4">Perbarui Produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </form>
</div>
@endsection