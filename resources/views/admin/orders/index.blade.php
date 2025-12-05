@extends('layouts.admin')

@section('admin-content')
<style>
    .admin-container {
        max-width: 1200px;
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
        margin: 0;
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
    .status-cancelled {
        background: #fab1a0;
        color: #d63031;
    }
    .action-links {
        display: flex;
        gap: 8px;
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
    .btn-view {
        background: #00b894;
        color: white;
    }
    .btn-view:hover {
        background: #00a383;
    }
    .pagination {
        margin-top: 30px;
        text-align: center;
    }
    .pagination a, .pagination span {
        padding: 8px 12px;
        margin: 0 4px;
        border-radius: 5px;
        background: #f0f0f0;
        color: #333;
        text-decoration: none;
        display: inline-block;
    }
    .pagination .active {
        background: #667eea;
        color: white;
    }
</style>

<div class="admin-container">
    <div class="page-header">
        <h1>Kelola Pesanan</h1>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->user->name ?? 'Unknown' }}</td>
                    <td>{{ formatCurrency($order->total_amount) }}</td>
                    <td>{{ ucfirst($order->payment_method) }}</td>
                    <td>
                        <span class="status-badge" style="background: {{ $order->payment_status == 'completed' ? '#d4edda' : '#f8d7da' }}; color: {{ $order->payment_status == 'completed' ? '#155724' : '#721c24' }};">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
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
                    <td colspan="8" style="text-align: center; color: #999; padding: 40px;">
                        Tidak ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div class="pagination">
        {{ $orders->links() }}
    </div>
    @endif
    </div>
@endsection
