@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Products </h1>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add New Product</a>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-success mb-3">View Orders</a>
    <a href="{{ route('products.trash') }}" class="btn btn-secondary mb-3">View Trash</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
 @isset($products)
    @if($products->count())
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price ($)</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
           
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td> 
                <td>{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->category ? $product->category->name : 'No Category' }}</td> 
                <td>
                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('products.edit', $product) }}"class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
            @endisset
        </tbody>
    </table>

    {{ $products->links() }}

    @else
    <p>No products found.</p>
    @endif
</div>
@endsection
