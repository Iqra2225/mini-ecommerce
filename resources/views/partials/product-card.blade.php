<div class="col-md-6 col-lg-4 col-xl-3">
    <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid w-100 rounded-top" alt="{{ $product->name }}">
        </div>
        <div class="p-3 border border-secondary border-top-0 rounded-bottom">
            <h5>{{ $product->name }}</h5>
            <p>{{ Str::limit($product->description, 50) }}</p>
            <div class="d-flex justify-content-between">
                <span class="text-dark fw-bold">${{ $product->price }}</span>
                <a href="{{ route('shop.show', $product->id) }}" class="btn btn-sm btn-primary">View</a>
                 <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary btn-sm" type="submit">
                            Add to Cart
                        </button>
                    </form>

                
            </div>
        </div>
    </div>
</div>
