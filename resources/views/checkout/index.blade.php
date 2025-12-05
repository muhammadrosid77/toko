@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h1>Checkout</h1>
<hr>

@livewire('checkout-form')

<script>
    // Listen for checkout-success event dan redirect
    Livewire.on('checkout-success', (data) => {
        const orderId = data.orderId;
        console.log('Checkout success, redirecting to order:', orderId);
        window.location.href = '/orders/' + orderId;
    });
</script>
@endsection
