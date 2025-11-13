<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - BlissBox</title>
    
    <!-- Add Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .cart-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .cart-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            padding: 15px 0;
            border-bottom: 2px solid #eee;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        
        .item-details h3 {
            margin-bottom: 5px;
            color: #2c3e50;
        }
        
        .item-details p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .price, .quantity, .total {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
        }
        
        .quantity-btn {
            background-color: #ecf0f1;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quantity-input {
            width: 50px;
            text-align: center;
            margin: 0 10px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .cart-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        
        .continue-shopping {
            background-color: transparent;
            border: 2px solid #3498db;
            color: #3498db;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .continue-shopping:hover {
            background-color: #3498db;
            color: white;
        }
        
        .checkout-btn {
            background-color: #e74c3c;
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .checkout-btn:hover {
            background-color: #c0392b;
        }
        
        .checkout-btn:disabled {
            background-color: #95a5a6;
            cursor: not-allowed;
        }
        
        .remove-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .seller-note {
            margin-top: 30px;
        }
        
        .seller-note textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
            min-height: 100px;
            margin-top: 10px;
        }
        
        .footer-info {
            text-align: center;
            margin-top: 30px;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px 20px;
        }
        
        .empty-cart h3 {
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .cart-header, .cart-item {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .cart-header {
                display: none;
            }
            
            .cart-item {
                border: 1px solid #eee;
                border-radius: 5px;
                padding: 15px;
                margin-bottom: 15px;
            }

            .cart-footer {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Include your header -->
    @include('partials.header')
    
    <div class="container">
        <header>
            <h1>SHOPPING CART</h1>
        </header>
        
        <!-- Display success/error messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <div class="cart-container">
            @if(empty($cart))
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                    <h3>Your cart is empty</h3>
                    <p class="text-muted mb-4">Start shopping to add items to your cart</p>
                    <a href="{{ route('products') }}" class="continue-shopping">Continue Shopping</a>
                </div>
            @else
                <div class="cart-header">
                    <div>ITEM</div>
                    <div>PRICE</div>
                    <div>QUANTITY</div>
                    <div>TOTAL</div>
                </div>
                
                @foreach($cart as $id => $item)
                <div class="cart-item">
                    <div class="item-details">
                        <div class="d-flex align-items-center">
                            @if(isset($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" 
                                     class="me-3 rounded" style="width: 80px; height: 80px; object-fit: cover;">
                            @endif
                            <div>
                                <h3 class="mb-1">{{ $item['name'] }}</h3>
                                <p class="mb-0 text-muted">Sold By: {{ $item['seller'] ?? 'BlissBox' }}</p>
                            </div>
                        </div>
                        <form action="{{ route('cart.remove', $id) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="remove-btn">
                                <i class="fas fa-trash me-1"></i>Remove
                            </button>
                        </form>
                    </div>
                    <div class="price">R {{ number_format($item['price'], 2) }}</div>
                    <div class="quantity">
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                            @csrf
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn decrease-btn" data-id="{{ $id }}">-</button>
                                <input type="number" name="quantity" class="quantity-input" value="{{ $item['quantity'] }}" min="1" readonly id="quantity-{{ $id }}">
                                <button type="button" class="quantity-btn increase-btn" data-id="{{ $id }}">+</button>
                            </div>
                            <input type="hidden" name="product_id" value="{{ $id }}">
                        </form>
                    </div>
                    <div class="total" id="total-{{ $id }}">R {{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                </div>
                @endforeach
                
                <div class="cart-footer">
                    <a href="{{ route('products') }}" class="continue-shopping">
                        <i class="fas fa-arrow-left me-2"></i>CONTINUE SHOPPING
                    </a>
                    <div class="d-flex align-items-center">
                        <strong class="me-3">Grand Total: R<span id="grand-total">{{ number_format($total, 2) }}</span></strong>
                        
                        <!-- FIXED CHECKOUT BUTTON -->
                        <a href="{{ route('cart.checkout') }}" class="checkout-btn">
                            <i class="fas fa-lock me-2"></i>PROCEED TO CHECKOUT
                        </a>
                    </div>
                </div>
                
                <div class="seller-note">
                    <label for="note">Add a note for the seller...</label>
                    <textarea id="note" placeholder="Any special instructions or requests..."></textarea>
                </div>

                <!-- Clear Cart Option -->
                <div class="text-end mt-3">
                    <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-trash me-2"></i>Clear Entire Cart
                        </button>
                    </form>
                </div>
            @endif
        </div>
        
        <div class="footer-info">
            <p>BlissBox - Perfect Gifts for Every Occasion</p>
            <p class="small">Free shipping on orders over R 500 | 30-day return policy</p>
        </div>
    </div>

    <!-- Include your footer -->
    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Cart page loaded successfully');
            
            // Quantity controls
            document.querySelectorAll('.increase-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');
                    const quantityInput = document.getElementById('quantity-' + productId);
                    const currentQuantity = parseInt(quantityInput.value);
                    quantityInput.value = currentQuantity + 1;
                    updateCartItem(productId, currentQuantity + 1);
                });
            });

            document.querySelectorAll('.decrease-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');
                    const quantityInput = document.getElementById('quantity-' + productId);
                    const currentQuantity = parseInt(quantityInput.value);
                    
                    if (currentQuantity > 1) {
                        quantityInput.value = currentQuantity - 1;
                        updateCartItem(productId, currentQuantity - 1);
                    }
                });
            });

            function updateCartItem(productId, newQuantity) {
                // Create a form and submit it to update the cart
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/cart/update/${productId}`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                const quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = 'quantity';
                quantityInput.value = newQuantity;
                form.appendChild(quantityInput);
                
                document.body.appendChild(form);
                form.submit();
            }

            // Check if checkout button exists and is working
            const checkoutBtn = document.querySelector('.checkout-btn');
            if (checkoutBtn) {
                console.log('Checkout button found:', checkoutBtn.href);
                checkoutBtn.addEventListener('click', function(e) {
                    console.log('Checkout button clicked, navigating to:', this.href);
                });
            } else {
                console.error('Checkout button not found!');
            }
        });
    </script>
</body>
</html>