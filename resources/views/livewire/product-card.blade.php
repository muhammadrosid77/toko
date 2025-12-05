<div class="product-card" style="width: 100%;">
    <div class="card" style="height: 100%; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'">
        <div class="product-image-wrapper">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="product-image" alt="{{ $product->name }}">
            @else
                <div class="no-image-placeholder">Tidak Ada Gambar</div>
            @endif
        </div>

        <div class="card-body product-card-body">
            <h5 class="card-title">{{ $product->name }}</h5>
            <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
            
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="text-primary">{{ formatCurrency($product->price) }}</h6>
                @if($product->stock > 0)
                    <span class="badge bg-success">Tersedia</span>
                @else
                    <span class="badge bg-danger">Habis Terjual</span>
                @endif
            </div>

            <div class="mt-3">
                @if($product->stock > 0)
                    @auth
                        <button 
                            wire:click="addToCart"
                            class="btn {{ $inCart ? 'btn-warning' : 'btn-primary' }} w-100"
                        >
                            {{ $inCart ? '✓ Sudah di Keranjang' : 'Tambah ke Keranjang' }}
                        </button>
                    @else
                        <a href="/login" class="btn btn-primary w-100">Masuk untuk Membeli</a>
                    @endauth
                @else
                    <button class="btn btn-secondary w-100" disabled>Habis Terjual</button>
                @endif
            </div>

            <a href="/products/{{ $product->slug }}" class="btn btn-link w-100 mt-2">Lihat Detail</a>
        </div>
    </div>
</div>
