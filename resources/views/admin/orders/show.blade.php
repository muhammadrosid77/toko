@extends('layouts.admin')

@section('admin-content')
<style>
    .admin-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 30px 20px;
    }
    .page-header {
        margin-bottom: 30px;
        border-bottom: 2px solid #667eea;
        padding-bottom: 20px;
    }
    .page-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
        margin: 0 0 10px 0;
    }
    .breadcrumb {
        font-size: 0.9rem;
        color: #666;
    }
    .breadcrumb a {
        color: #667eea;
        text-decoration: none;
    }
    .breadcrumb a:hover {
        text-decoration: underline;
    }
    .section {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .section h2 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        border-bottom: 2px solid #667eea;
        padding-bottom: 10px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .info-item {
        padding: 15px;
        background: #f9f9f9;
        border-radius: 5px;
        border-left: 4px solid #667eea;
    }
    .info-item label {
        display: block;
        font-weight: 600;
        color: #667eea;
        font-size: 0.85rem;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
    .info-item .value {
        font-size: 1.1rem;
        color: #333;
        font-weight: 600;
    }
    .status-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    .status-pending {
        background: #ffeaa7;
        color: #d63031;
    }
    .status-processing {
        background: #74b9ff;
        color: #0984e3;
    }
    .status-shipped {
        background: #55efc4;
        color: #00b894;
    }
    .status-delivered {
        background: #81ecec;
        color: #00cec9;
    }
    .status-cancelled {
        background: #fab1a0;
        color: #d63031;
    }
    .payment-completed {
        background: #d4edda;
        color: #155724;
    }
    .table-container {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    thead {
        background: #f5f5f5;
        border-bottom: 2px solid #667eea;
    }
    th {
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #333;
    }
    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
    }
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .form-actions {
        display: flex;
        gap: 10px;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    .btn-secondary {
        background: #f0f0f0;
        color: #333;
    }
    .btn-secondary:hover {
        background: #e0e0e0;
    }
    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
</style>

<div class="admin-container">
    <div class="page-header">
        <h1>Detail Pesanan #{{ $order->order_number }}</h1>
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> / 
            <a href="{{ route('admin.orders') }}">Pesanan</a> / 
            {{ $order->order_number }}
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <!-- Order Info -->
    <div class="section">
        <h2>Informasi Pesanan</h2>
        <div class="info-grid">
            <div class="info-item">
                <label>No. Pesanan</label>
                <div class="value">{{ $order->order_number }}</div>
            </div>
            <div class="info-item">
                <label>Tanggal</label>
                <div class="value">{{ $order->created_at->format('M d, Y H:i') }}</div>
            </div>
            <div class="info-item">
                <label>Total</label>
                <div class="value">{{ formatCurrency($order->total_amount) }}</div>
            </div>
            <div class="info-item">
                <label>Pembayaran</label>
                <div class="value">
                    <span class="status-badge payment-completed">{{ ucfirst($order->payment_status) }}</span>
                </div>
            </div>
            <div class="info-item">
                <label>Customer</label>
                <div class="value">{{ $order->user->name ?? 'Unknown' }}</div>
            </div>
            <div class="info-item">
                <label>Email</label>
                <div class="value" style="font-size: 0.95rem;">{{ $order->user->email ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="section">
        <h2>Produk Pesanan</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product->name ?? 'Produk tidak ditemukan' }}</strong>
                        </td>
                        <td>{{ formatCurrency($item->price) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ formatCurrency($item->total) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999;">Tidak ada item</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Shipping Address -->
    <div class="section">
        <h2>Alamat Pengiriman</h2>
        @php
            $address = json_decode($order->shipping_address, true);
        @endphp
        <div class="info-grid">
            <div class="info-item">
                <label>Nama</label>
                <div class="value">{{ $address['name'] ?? '-' }}</div>
            </div>
            <div class="info-item">
                <label>Alamat</label>
                <div class="value">{{ $address['address'] ?? '-' }}</div>
            </div>
            <div class="info-item">
                <label>Kota</label>
                <div class="value">{{ $address['city'] ?? '-' }}</div>
            </div>
            <div class="info-item">
                <label>Provinsi</label>
                <div class="value">{{ $address['state'] ?? '-' }}</div>
            </div>
            <div class="info-item">
                <label>Kode Pos</label>
                <div class="value">{{ $address['zip'] ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Update Status -->
    <div class="section">
        <h2>Update Status Pesanan</h2>
        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="form-group">
                <label for="status">Status Pesanan</label>
                <select id="status" name="status" required>
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Status</button>
                <a href="{{ route('admin.orders') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
    </div>
@endsection
