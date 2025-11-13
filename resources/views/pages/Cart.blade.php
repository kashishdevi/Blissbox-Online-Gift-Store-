<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - BlissBox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e83e8c;
            --secondary-color: #6f42c1;
        }
        
        .cart-item {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .quantity-input {
            width: 70px;
            text-align: center;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background-color: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}" style="font-weight: 700; font-size: 1.8rem; color: #e83e8c;">BlissBox</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products') }}">All Products</a></li>
                </ul>
                <div class="d-flex">
                    <a href="{{ route('cart') }}" class="nav-link position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        @php
                            $cartCount = 0;
                            if(session('cart')) {
                                $cartCount = array_sum(array_column(session('cart'), 'quantity'));
                            }
                        @endphp
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="text-center mb-4">SHOPPING CART</h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(empty($cart))
            <div class="empty-cart">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted mb-4">Start shopping to add items to your cart</p>
                <a href="{{ route('products') }}" class="btn btn-primary btn-lg">Continue Shopping</a>
            </div>
        @else
            <div class="row">
                <div class="col-lg-8">
                    @foreach($cart as $item)
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="img-fluid rounded" style="height: 80px; object-fit: cover;">
                            </div>
                            <div class="col-md-4">
                                <h5 class="mb-1">{{ $item['name'] }}</h5>
                                <p class="text-muted mb-0">₨ {{ number_format($item['price'], 2) }}</p>
                            </div>
                            <div class="col-md-3">
                                <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-flex align-items-center">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control quantity-input">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm ms-2">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-2">
                                <strong>₨ {{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                            </div>
                            <div class="col-md-1">
                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between mt-4">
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

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>₨ {{ number_format($total, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>₨ {{ $total > 8500 ? '0.00' : '500.00' }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong>₨ {{ number_format($total + ($total > 8500 ? 0 : 500), 2) }}</strong>
                            </div>
                            
                            @if($total > 8500)
                                <div class="alert alert-success">
                                    <i class="fas fa-shipping-fast me-2"></i>
                                    Free shipping applied!
                                </div>
                            @else
                                <div class="alert alert-info">
                                    Add ₨ {{ number_format(8500 - $total, 2) }} more for free shipping!
                                </div>
                            @endif

                            <a href="{{ route('cart.checkout') }}" class="btn btn-primary w-100 btn-lg">
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>