@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">My Wishlist</h1>
        </div>
    </div>

    @if(empty($wishlist))
        <div class="row">
            <div class="col-12 text-center py-5">
                <div class="empty-wishlist">
                    <i class="fas fa-heart fa-4x text-muted mb-4"></i>
                    <h3>Your wishlist is empty</h3>
                    <p class="text-muted mb-4">Save your favorite items here for later</p>
                    <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            @foreach($wishlist as $item)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card h-100 shadow-sm">
                        <img src="{{ $item['image'] }}" 
                             class="card-img-top" 
                             alt="{{ $item['name'] }}"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item['name'] }}</h5>
                            <p class="card-text text-muted small">{{ $item['category'] }}</p>
                            <p class="price h5 text-primary">${{ number_format($item['price'], 2) }}</p>
                            
                            <div class="mt-auto">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('product', $item['id']) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                    
                                    <form action="{{ route('wishlist.moveToCart', $item['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('wishlist.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger w-100">
                                            <i class="fas fa-trash me-1"></i>Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <form action="{{ route('wishlist.clear') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-trash me-2"></i>Clear Wishlist
                    </button>
                </form>
                <a href="{{ route('products') }}" class="btn btn-primary ms-2">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    @endif
</div>

<style>
.empty-wishlist {
    padding: 60px 0;
}

.product-card {
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
}

.btn {
    border-radius: 8px;
}
</style>
@endsection