@extends('layouts.app')

@section('title', 'Detail Pesanan - ' . $order->order_number)

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <a href="/orders" class="btn btn-outline-secondary">&larr; Kembali ke Pesanan</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h4>Pesanan {{ $order->order_number }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Tanggal Pesanan:</strong><br>
                        {{ $order->created_at->format('M d, Y g:i A') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong><br>
                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'processing' ? 'info' : ($order->status === 'pending' ? 'warning' : 'danger')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                <hr>

                <h5>Item Pesanan</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        @if($item->product)
                                            <a href="/products/{{ $item->product->slug }}">
                                                {{ $item->product->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">Produk dihapus</span>
                                        @endif
                                    </td>
                                    <td>{{ formatCurrency($item->price) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ formatCurrency($item->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5>Alamat Pengiriman</h5>
            </div>
            <div class="card-body">
                @php
                    $address = json_decode($order->shipping_address, true);
                @endphp
                @if($address && isset($address['name']))
                    <p>
                        <strong>{{ $address['name'] }}</strong><br>
                        {{ $address['address'] ?? 'N/A' }}<br>
                        {{ $address['city'] ?? '' }}, {{ $address['state'] ?? '' }} {{ $address['zip'] ?? '' }}
                    </p>
                @else
                    <p class="text-muted">Alamat tidak tersedia</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-light">
                <h5>Ringkasan Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>{{ formatCurrency($order->total_amount) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Pengiriman:</span>
                    <span>Gratis</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong>{{ formatCurrency($order->total_amount) }}</strong>
                </div>

                <hr>

                <h6>Metode Pembayaran</h6>
                <p>{{ ucfirst($order->payment_method) }}</p>
                <p class="text-muted"><small>Status Pembayaran: {{ ucfirst($order->payment_status ?? 'pending') }}</small></p>

                @if($order->stripe_payment_id)
                    <p class="text-muted"><small>ID Stripe: {{ $order->stripe_payment_id }}</small></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
