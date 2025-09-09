@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Orders</h1>

    {{-- Filter dropdown --}}
    <form method="GET" class="mb-3">
        <select name="status" onchange="this.form.submit()" class="form-select w-auto d-inline-block">
            <option value="">All</option>
            <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
            <option value="shipped" {{ request('status')=='shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Completed</option>
        </select>
    </form>

    {{-- Orders table --}}
    @if($orders->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Items</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                    <td>${{ number_format($order->total_price, 2) }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>
                        <ul>
                            @foreach($order->items as $item)
                                <li>{{ $item->product->name }} (x{{ $item->quantity }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-flex gap-2">
    @csrf
    @method('PATCH')
    <select name="status" class="form-select form-select-sm w-auto">
        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
    </select>
    <button type="submit" class="btn btn-sm btn-warning">Update</button>
</form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Bootstrap 5 pagination --}}
        <div class="d-flex justify-content-center">
    {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>
    @else
        <p>No orders found.</p>
    @endif
</div>
@endsection
