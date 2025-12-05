<div class="checkout-form">
    <div class="row">
        <div class="col-md-8">
            <h3>Informasi Pengiriman</h3>
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input 
                                type="text" 
                                wire:model="name" 
                                class="form-control"
                                @error('name') is-invalid @enderror
                            >
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input 
                                type="email" 
                                wire:model="email" 
                                class="form-control"
                                @error('email') is-invalid @enderror
                            >
                            @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input 
                        type="text" 
                        wire:model="address" 
                        class="form-control"
                        @error('address') is-invalid @enderror
                    >
                    @error('address') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Kota</label>
                            <input 
                                type="text" 
                                wire:model="city" 
                                class="form-control"
                                @error('city') is-invalid @enderror
                            >
                            @error('city') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Provinsi</label>
                            <input 
                                type="text" 
                                wire:model="state" 
                                class="form-control"
                                @error('state') is-invalid @enderror
                            >
                            @error('state') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Kode Pos</label>
                            <input 
                                type="text" 
                                wire:model="zip" 
                                class="form-control"
                                @error('zip') is-invalid @enderror
                            >
                            @error('zip') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <h3 class="mt-4">Informasi Pembayaran</h3>

                <div class="mb-3">
                    <label class="form-label">Nomor Kartu</label>
                    <input 
                        type="text" 
                        wire:model="cardNumber" 
                        placeholder="4111 1111 1111 1111"
                        class="form-control"
                        @error('cardNumber') is-invalid @enderror
                    >
                    @error('cardNumber') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Kadaluarsa</label>
                            <input 
                                type="text" 
                                wire:model="cardExpiry" 
                                placeholder="MM/YY"
                                class="form-control"
                                @error('cardExpiry') is-invalid @enderror
                            >
                            @error('cardExpiry') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">CVV</label>
                            <input 
                                type="text" 
                                wire:model="cardCvc" 
                                placeholder="123"
                                class="form-control"
                                @error('cardCvc') is-invalid @enderror
                            >
                            @error('cardCvc') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                @if($message)
                    <div class="alert {{ strpos($message, 'successfully') ? 'alert-success' : 'alert-danger' }}">
                        {{ $message }}
                    </div>
                @endif

                <button 
                    type="submit" 
                    class="btn btn-success btn-lg w-100"
                    wire:loading.attr="disabled"
                    @if($processing) disabled @endif
                >
                    @if($processing)
                        <span wire:loading>Memproses...</span>
                    @else
                        Selesaikan Pembelian - {{ formatCurrency($total) }}
                    @endif
                </button>
            </form>
        </div>

        <div class="col-md-4">
            <div class="order-summary" style="background-color: #f9f9f9; padding: 20px; border-radius: 5px; border: 1px solid #eee; position: sticky; top: 80px;">
                <h4>Ringkasan Pesanan</h4>
                <hr>
                <p><strong>Total Pembayaran:</strong></p>
                <h3 class="text-primary">{{ formatCurrency($total) }}</h3>
                <hr>
                <p class="text-muted">
                    Gunakan kartu uji: 4111 1111 1111 1111<br>
                    Tanggal apapun & CVV 3 digit apapun
                </p>
            </div>
        </div>
    </div>
</div>