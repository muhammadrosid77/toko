<div class="product-search" style="position: relative;">
    <div class="search-container">
        <input 
            type="text" 
            wire:model.live="search" 
            placeholder="Cari produk..."
            class="form-control search-bar"
        >
    </div>

    @if(count($products) > 0)
        <div class="search-results" style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; max-height: 400px; overflow-y: auto; z-index: 1000; margin-top: -1px;">
            <ul class="list-group" style="margin: 0; border-radius: 0;">
                @foreach($products as $product)
                    <li class="list-group-item" style="border: none; border-bottom: 1px solid #eee; padding: 0.75rem;">
                        <a href="/products/{{ $product->slug }}" style="text-decoration: none; color: inherit; display: block;">
                            <strong>{{ $product->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $product->description }}</small>
                            <br>
                            <span class="badge bg-primary">{{ formatCurrency($product->price) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @elseif($search !== '')
        <div class="alert alert-info mt-3">
            Tidak ada produk yang cocok dengan "{{ $search }}"
        </div>
    @endif
</div>