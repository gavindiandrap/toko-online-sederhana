@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<div class="card-soft p-5 text-center my-4">
    <h2 class="fw-bold text-primary">404</h2>
    <p class="text-muted">Halaman yang kamu cari tidak ditemukan.</p>
    <a href="{{ route('catalog.index') }}" class="btn btn-brand">Kembali ke Katalog</a>
</div>
@endsection