@extends('layouts.themecss')
@section('title', 'Checkout')
@section('content')
<div class="container">
    <h1>Checkout</h1>
 @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <p>Total: <strong>${{ array_sum(array_column($cart, 'subtotal')) }}</strong></p>
        <button type="submit" class="btn btn-primary">Place Order</button>
    </form>
</div>
@endsection
