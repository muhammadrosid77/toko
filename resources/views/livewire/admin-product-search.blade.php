<div style="padding:16px;">
    <div style="display:flex; gap:12px; margin-bottom:12px; align-items:center;">
        <input type="text" wire:model.debounce.300ms="query" placeholder="Cari produk..." style="flex:1; padding:10px; border-radius:6px; border:1px solid #ddd;">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td style="width:100px;">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="" style="width:80px; height:auto; border-radius:6px;">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>${{ number_format($product->price,2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <div class="action-links">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn-edit">Edit</a>
                            <button wire:click="deleteProduct({{ $product->id }})" onclick="return confirm('Yakin hapus produk ini?')" class="btn-delete">Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:30px; color:#999;">Tidak ada produk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:12px;">
        {{ $products->links() }}
    </div>
</div>
