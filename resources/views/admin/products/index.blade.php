@extends('layouts.admin')

@section('admin-content')
<style>
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 20px;
    }
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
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
    .btn-primary {
        padding: 10px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 5px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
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
    .action-links {
        display: flex;
        gap: 8px;
    }
    .action-links a, .action-links form {
        display: inline-block;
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
    .btn-edit {
        background: #667eea;
        color: white;
    }
    .btn-edit:hover {
        background: #5568d3;
    }
    .btn-delete {
        background: #ff7675;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-delete:hover {
        background: #d63031;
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
        <h1>Kelola Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Tambah Produk</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div>
        @livewire('admin-product-search')
    </div>
    </div>
@endsection
