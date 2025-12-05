<div class="shopping-cart" style="margin: 20px 0;">
    @if(count($cartItems) > 0)
        <div class="cart-items">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>{{ $item['product']['name'] }}</td>
                            <td>{{ formatCurrency($item['product']['price']) }}</td>
                            <td>
                                <input 
                                    type="number" 
                                    wire:change="updateQuantity({{ $item['id'] }}, $event.target.value)"
                                    value="{{ $item['quantity'] }}"
                                    min="1"
                                    class="form-control"
                                    style="width: 70px;"
                                >
                            </td>
                            <td>{{ formatCurrency($item['product']['price'] * $item['quantity']) }}</td>
                            <td>
                                <button 
                                    wire:click="removeItem({{ $item['id'] }})" 
                                    class="btn btn-danger btn-sm"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-summary" style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-top: 20px;">
            <h4>Ringkasan Keranjang</h4>
            <p>Total Item: {{ count($cartItems) }}</p>
            <h5>Total: {{ formatCurrency($total) }}</h5>
            <a href="/checkout" class="btn btn-success btn-lg">Lanjut ke Pembayaran</a>
        </div>
    @else
        <div class="alert alert-info">
            Keranjang Anda kosong. <a href="/products">Lanjutkan berbelanja</a>
        </div>
    @endif
</div>