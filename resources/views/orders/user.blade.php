@extends('layouts.themecss')

@section('content')
<div class="container">
    <h1>My Orders</h1>

    @forelse($orders as $order)
        <div class="card mb-3">
            <div class="card-body">
                <h5>Order #{{ $order->id }} - {{ ucfirst($order->status) }}</h5>
                <p>Total: ${{ number_format($order->total_price, 2) }}</p>
                <ul>
                    @foreach($order->items as $item)
                        <li>{{ $item->product->name }} (x{{ $item->quantity }})</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @empty
        <p>You have no orders yet.</p>
    @endforelse
</div>
@endsection
