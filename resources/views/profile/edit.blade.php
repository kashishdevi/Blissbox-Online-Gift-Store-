@extends('layouts.app')

@section('title', 'Shopping Cart - BlissBox')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Shopping Cart</h1>
        </div>
    </div>

    @if(empty($cartItems))
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h4>Your cart is empty</h4>
                    <p>Start shopping to add items to your cart!</p>
                    <a href="{{ route('products') }}" class="btn btn-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cartItems as $item)
                        <div class="row align-items-center mb-4 pb-4 border-bottom">
                            <div class="col-md-2">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="img-fluid rounded">
                            </div>
                            <div class="col-md-4">
                                <h5 class="mb-1">{{ $item['name'] }}</h5>
                                <p class="text-muted mb-1">Code: {{ $item['code'] }}</p>
                                <p class="text-muted mb-0">Seller: {{ $item['seller'] }}</p>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group">
                                    <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-flex">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm ms-2">Update</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-end">
                                    @if($item['original_price'] > $item['price'])
                                        <small class="text-muted text-decoration-line-through">₹{{ number_format($item['original_price'], 2) }}</small><br>
                                    @endif
                                    <strong class="text-primary">₹{{ number_format($item['price'], 2) }}</strong>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-end">
                                    <strong>₹{{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-danger p-0 ms-2" title="Remove item">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('products') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                    </a>
                                    <form action="{{ route('cart.clear') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="fas fa-trash me-2"></i>Clear Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal:</span>
                            <span>₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax (10%):</span>
                            <span>₹{{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping:</span>
                            <span class="text-success">FREE</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="text-primary">₹{{ number_format($total, 2) }}</strong>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100 btn-lg">
                            Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="mb-3">Secure Shopping</h6>
                        <div class="row text-center">
                            <div class="col-4">
                                <i class="fas fa-shield-alt text-primary fa-2x mb-2"></i>
                                <p class="small mb-0">Secure Payment</p>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-truck text-primary fa-2x mb-2"></i>
                                <p class="small mb-0">Free Shipping</p>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-undo-alt text-primary fa-2x mb-2"></i>
                                <p class="small mb-0">Easy Returns</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('styles')
<style>
    .input-group {
        max-width: 120px;
    }
    .border-bottom {
        border-color: #e9ecef !important;
    }
</style>
@endsection