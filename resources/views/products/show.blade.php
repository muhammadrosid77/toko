@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row">
    <div class="col-md-6">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}">
        @else
            <div style="background-color: #f0f0f0; height: 400px; display: flex; align-items: center; justify-content: center; color: #999;">
                Tidak Ada Gambar
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <h1>{{ $product->name }}</h1>
        
        <div class="mb-3">
            <span class="badge bg-primary">{{ $product->category->name }}</span>
        </div>

        <h3 class="text-primary mb-3">{{ formatCurrency($product->price) }}</h3>

        <div class="mb-3">
            @if($product->stock > 0)
                <span class="badge bg-success">Tersedia ({{ $product->stock }} produk)</span>
            @else
                <span class="badge bg-danger">Habis Terjual</span>
            @endif
        </div>

        <div class="description mb-4">
            <h4>Deskripsi</h4>
            <p>{{ $product->description }}</p>
        </div>

        @auth
            @if($product->stock > 0)
                <form action="#" wire:submit.prevent="">
                    <div class="input-group mb-3" style="width: 150px;">
                        <button class="btn btn-outline-secondary" type="button">-</button>
                        <input type="number" class="form-control" value="1" min="1">
                        <button class="btn btn-outline-secondary" type="button">+</button>
                    </div>
                    <button class="btn btn-primary btn-lg" wire:click="addToCart">
                        Tambah ke Keranjang
                    </button>
                </form>
            @else
                <button class="btn btn-secondary btn-lg" disabled>Habis Terjual</button>
            @endif
        @else
            <a href="/login" class="btn btn-primary btn-lg">Masuk untuk Membeli</a>
        @endauth

        <div class="mt-4">
            <a href="/products" class="btn btn-outline-secondary">Kembali ke Produk</a>
        </div>
    </div>
</div>
@endsection
