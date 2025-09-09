@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Product Details</h1>

    <div class="card mb-3" style="max-width: 540px;">
        <div class="row g-0">
            @if($product->image)
            <div class="col-md-4">
                <img src="{{ asset('storage/images/' . $product->image) }}" class="img-fluid rounded-start" alt="{{ $product->name }}">
            </div>
            @endif
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ $product->description }}</p>
                    <p class="card-text"><strong>Price: </strong>${{ number_format($product->price, 2) }}</p>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
