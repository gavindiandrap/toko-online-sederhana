@extends('layouts.app')

@section('title', 'Tambah Produk - Admin')

@section('content')
<h4 class="fw-bold mb-4">Tambah Produk Baru</h4>

<div class="card-soft p-4">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" min="100" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok Awal</label>
                <input type="number" name="stock" value="{{ old('stock', 10) }}" min="0" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Produk</label>
            <textarea name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Produk (Opsional, maks 2MB)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>
            <label class="form-check-label" for="is_active">Tampilkan produk di katalog</label>
        </div>

        <button type="submit" class="btn btn-brand px-4">Simpan Produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection