@extends('layouts.admin')

@section('admin-content')
<style>
    .admin-container {
        max-width: 800px;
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
    .form-container {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .form-group {
        margin-bottom: 25px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }
    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.3s ease;
    }
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .form-group textarea {
        resize: vertical;
        min-height: 120px;
    }
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }
    .btn {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 5px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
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
    .error-message {
        color: #d63031;
        font-size: 0.85rem;
        margin-top: 5px;
    }
</style>

<div class="admin-container">
    <div class="page-header">
        <h1>{{ isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>
    </div>

    <div class="form-container">
        @livewire('admin-product-form')
    </div>
    </div>
@endsection
