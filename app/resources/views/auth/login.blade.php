@extends('layouts.app')

@section('title', 'Masuk - Toko Online Sederhana')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card-soft p-4">
            <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
            <p class="text-muted small mb-4">Silakan masuk untuk mulai belanja atau mengelola toko.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-brand w-100 py-2">Masuk</button>
            </form>

            <hr class="my-4">
            <p class="small text-muted mb-2">Akun uji coba (seeder):</p>
            <div class="small bg-light p-2 rounded-3 mb-3">
                <div><strong>Admin:</strong> admin@toko.test / password123</div>
                <div><strong>Pelanggan:</strong> pelanggan@toko.test / password123</div>
            </div>

            <p class="small text-center mb-0">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection