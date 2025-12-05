@extends('layouts.admin')

@section('admin-content')
<style>
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 20px;
    }
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #667eea;
        padding-bottom: 20px;
    }
    .admin-header h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin: 0;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .stat-card h3 {
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 10px;
        opacity: 0.9;
    }
    .stat-card .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
    }
    .admin-section {
        margin-bottom: 40px;
    }
    .admin-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .admin-section-header h2 {
        font-size: 1.5rem;
        color: #333;
        margin: 0;
    }
    .btn-primary, .btn-secondary {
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
    .table-container {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
    }
    td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    tbody tr:hover {
        background: #f9f9f9;
    }
    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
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
    .action-links {
        display: flex;
        gap: 10px;
    }
    .action-links a {
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 0.85rem;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .action-links .btn-edit {
        background: #667eea;
        color: white;
    }
    .action-links .btn-edit:hover {
        background: #5568d3;
    }
    .action-links .btn-delete {
        background: #ff7675;
        color: white;
    }
    .action-links .btn-delete:hover {
        background: #d63031;
    }
    .action-links .btn-view {
        background: #00b894;
        color: white;
    }
    .action-links .btn-view:hover {
        background: #00a383;
    }
</style>

<div class="admin-container">
    <div class="admin-header">
        <h1>Dashboard Admin</h1>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Produk</h3>
            <div class="stat-value">{{ $totalProducts }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Pesanan</h3>
            <div class="stat-value">{{ $totalOrders }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Pendapatan</h3>
            <div class="stat-value">{{ formatCurrency($totalRevenue) }}</div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="admin-section">
        <div class="admin-section-header">
            <h2>Manajemen Produk</h2>
            <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Tambah Produk</a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders->take(5) as $order)
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999;">Tidak ada produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('admin.products') }}" class="btn-secondary">Lihat Semua Produk</a>
        </div>
    </div>

    <!-- Orders Section -->
    <div class="admin-section">
        <div class="admin-section-header">
            <h2>Pesanan Terbaru</h2>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->user->name ?? 'Unknown' }}</td>
                        <td>{{ formatCurrency($order->total_amount) }}</td>
                        <td>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-view">Lihat</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999;">Tidak ada pesanan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('admin.orders') }}" class="btn-secondary">Lihat Semua Pesanan</a>
        </div>
    </div>
    </div>
@endsection
