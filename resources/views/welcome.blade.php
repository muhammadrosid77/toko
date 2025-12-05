@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<!-- Hero Section -->
<div class="hero-section mb-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold mb-3">Selamat Datang di ECommerce</h1>
            <p class="fs-5 mb-4">Temukan koleksi produk berkualitas kami dengan harga terbaik. Belanja sekarang dan nikmati pengiriman cepat serta layanan pelanggan yang excellent.</p>
            <div class="d-flex gap-3 flex-wrap">
                @auth
                    <a href="/products" class="btn btn-light btn-lg fw-bold">
                        <i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang
                    </a>
                    <a href="/orders" class="btn btn-outline-light btn-lg fw-bold">
                        <i class="fas fa-receipt me-2"></i>Pesanan Saya
                    </a>
                @else
                    <a href="/products" class="btn btn-light btn-lg fw-bold">
                        <i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang
                    </a>
                    <a href="/login" class="btn btn-outline-light btn-lg fw-bold">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                    </a>
                @endauth
            </div>
        </div>
        <div class="col-md-6 text-center">
            <div style="background: rgba(255, 255, 255, 0.1); height: 350px; border-radius: 15px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                <div>
                    <i class="fas fa-shopping-cart" style="font-size: 5rem; color: white;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="row mb-5">
    <div class="col-md-4 mb-4">
        <div class="feature-box">
            <i class="fas fa-shipping-fast"></i>
            <h5 class="fw-bold mb-2">Pengiriman Cepat</h5>
            <p class="text-muted mb-0">Gratis ongkir untuk pembelian di atas Rp 100.000</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="feature-box">
            <i class="fas fa-lock"></i>
            <h5 class="fw-bold mb-2">Pembayaran Aman</h5>
            <p class="text-muted mb-0">Pembayaran Anda aman dengan enkripsi</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="feature-box">
            <i class="fas fa-undo"></i>
            <h5 class="fw-bold mb-2">Kemudahan Pengembalian</h5>
            <p class="text-muted mb-0">Jaminan uang kembali 30 hari</p>
        </div>
    </div>
</div>

<!-- Featured Products Section -->
<div class="my-5">
    <div class="mb-5">
        <h2 class="section-title">Produk Unggulan</h2>
    </div>
    <div class="row">
        @forelse(\App\Models\Product::where('is_active', true)->latest()->take(3)->get() as $product)
            <div class="col-md-4 mb-4">
                @livewire('product-card', ['product' => $product], key('featured-' . $product->id))
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    Belum ada produk tersedia. Silahkan cek kembali nanti!
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- CTA Section -->
<div class="bg-light p-5 rounded-3 text-center mb-5">
    <h3 class="fw-bold mb-3">Siap Berbelanja?</h3>
    <p class="text-muted mb-4">Jelajahi koleksi lengkap produk kami</p>
    <a href="/products" class="btn btn-primary btn-lg fw-bold">
        <i class="fas fa-arrow-right me-2"></i>Lihat Semua Produk
    </a>
</div>
@endsection
