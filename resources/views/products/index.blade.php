@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="mb-5">
    <h1 class="section-title">Produk Kami</h1>
    <p class="text-muted">Jelajahi koleksi produk berkualitas kami</p>
</div>

<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <!-- Search Card -->
        <div class="card mb-4 sticky-top" style="top: 20px;">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-search me-2"></i>Cari Produk
                </h6>
            </div>
            <div class="card-body">
                @livewire('product-search')
            </div>
        </div>

        <!-- Categories Card -->
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-list me-2"></i>Kategori
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <a href="/products" class="list-group-item list-group-item-action @if(!isset($category)) active @endif">
                        <i class="fas fa-th me-2"></i>Semua Produk
                    </a>
                    @foreach($categories as $cat)
                        <a href="/categories/{{ $cat->slug }}/products" 
                           class="list-group-item list-group-item-action @if(isset($category) && $category->id === $cat->id) active @endif">
                            <i class="fas fa-tag me-2"></i>{{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <!-- Category Header -->
        @if(isset($category))
            <div class="alert alert-light border-start border-4" style="border-left-color: #667eea !important;">
                <h5 class="mb-1">{{ $category->name }}</h5>
                <p class="text-muted mb-0">Menampilkan produk dalam kategori ini</p>
            </div>
        @endif

        <!-- Products Grid -->
        @if(count($products) > 0)
            <div class="row g-4">
                @foreach($products as $product)
                    <div class="col-md-6 col-lg-4">
                        @livewire('product-card', ['product' => $product], key('product-' . $product->id))
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <nav class="mt-5 d-flex justify-content-center">
                {{ $products->links() }}
            </nav>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h4 class="mt-3">Tidak Ada Produk</h4>
                <p class="text-muted">Coba sesuaikan pencarian Anda atau jelajahi kategori lain.</p>
                <a href="/products" class="btn btn-primary mt-3">
                    <i class="fas fa-arrow-left me-2"></i>Lihat Semua Produk
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
