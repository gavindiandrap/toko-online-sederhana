@extends('layouts.app')

@section('title', 'Daftar Akun - Toko Online Sederhana')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6">
        <div class="card-soft p-4">
            <h4 class="fw-bold mb-1">Daftar Pelanggan Baru</h4>
            <p class="text-muted small mb-4">Buat akun untuk menyimpan keranjang dan melacak pesanan.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. HP (Opsional)</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Pengiriman Default (Opsional)</label>
                    <textarea name="address" rows="2" class="form-control">{{ old('address') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-brand w-100 py-2">Buat Akun</button>
            </form>
        </div>
    </div>
</div>
@endsection