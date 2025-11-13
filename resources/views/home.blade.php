<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlissBox - Perfect Gifts for Every Occasion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e83e8c;
            --secondary-color: #6f42c1;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary-color);
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--dark-color);
            margin: 0 0.5rem;
        }
        
        .nav-link:hover {
            color: var(--primary-color);
        }
        
        .cart-icon {
            position: relative;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 6rem 0;
            text-align: center;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.75rem 2rem;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: #d62a7a;
            border-color: #d62a7a;
        }
        
        .section-title {
            text-align: center;
            font-weight: 700;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 3px;
            background-color: var(--primary-color);
            margin: 0.5rem auto;
        }
        
        .product-card {
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 2rem;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .product-title {
            font-weight: 600;
            margin-top: 1rem;
            color: var(--dark-color);
        }
        
        .product-price {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.2rem;
        }
        
        .seller {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .btn-add-to-cart {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
            width: 100%;
            margin-top: 15px;
        }
        
        .btn-add-to-cart:hover {
            background-color: #5a32a3;
            border-color: #5a32a3;
            color: white;
        }
        
        .newsletter-section {
            background-color: var(--light-color);
            padding: 4rem 0;
        }
        
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 4rem 0 2rem;
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.5rem;
        }
        
        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .newsletter-form {
            display: flex;
            margin-top: 1rem;
        }
        
        .newsletter-input {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 0.25rem 0 0 0.25rem;
        }
        
        .newsletter-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 0 1.5rem;
            border-radius: 0 0.25rem 0.25rem 0;
            font-weight: 600;
        }
        
        .copyright {
            text-align: center;
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid #495057;
            color: #adb5bd;
        }

        /* Toast notifications */
        .toast-container {
            z-index: 9999;
        }
    </style>
</head>
<body>
    <!-- Success Message Area -->
    @if(session('success'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
        <div class="toast show" role="alert">
            <div class="toast-header bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                {{ session('success') }}
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
        <div class="toast show" role="alert">
            <div class="toast-header bg-danger text-white">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong class="me-auto">Error</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                {{ session('error') }}
            </div>
        </div>
    </div>
    @endif

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">BlissBox</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('for.him') }}">For Him</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('for.her') }}">For Her</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('birthday') }}">Birthday</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('anniversary') }}">Anniversary</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('corporate') }}">Corporate</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products') }}">All Gifts</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="{{ route('cart') }}" class="nav-link cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        @php
                            $cartCount = 0;
                            if(session('cart')) {
                                $cartCount = array_sum(array_column(session('cart'), 'quantity'));
                            }
                        @endphp
                        <span class="cart-count">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Perfect Gifts for All Occasions</h1>
            <p class="hero-subtitle">Discover the perfect gift for every special moment in your life</p>
            <a href="{{ route('products') }}" class="btn btn-primary btn-lg">Shop Now</a>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">FEATURED PRODUCTS</h2>
            <div class="row g-4">
                @if(isset($featuredProducts) && count($featuredProducts) > 0)
                    @foreach($featuredProducts as $product)
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card">
                            <img src="{{ $product['image'] ?? 'https://images.unsplash.com/photo-1519238263530-99c1bf6c7bfe?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80' }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                            <div class="card-body">
                                <h5 class="card-title product-title">{{ $product['name'] }}</h5>
                                <p class="product-price">₨ {{ number_format($product['price'], 2) }}</p>
                                <p class="seller">Sold By: {{ $product['seller'] ?? 'BlissBox' }}</p>
                                
                                <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-add-to-cart">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p>No featured products available at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Popular Gifts Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">POPULAR GIFTS</h2>
            <div class="row g-4">
                @if(isset($popularProducts) && count($popularProducts) > 0)
                    @foreach($popularProducts as $product)
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card">
                            <img src="{{ $product['image'] ?? 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80' }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                            <div class="card-body">
                                <h5 class="card-title product-title">{{ $product['name'] }}</h5>
                                <p class="product-price">₨ {{ number_format($product['price'], 2) }}</p>
                                <p class="seller">Sold By: {{ $product['seller'] ?? 'BlissBox' }}</p>
                                
                                <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-add-to-cart">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p>No popular products available at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2>Stay Updated with Our Latest Offers</h2>
                    <p>Subscribe to our newsletter and be the first to know about new products and special discounts.</p>
                </div>
                <div class="col-lg-6">
                    <form class="newsletter-form">
                        @csrf
                        <input type="email" class="newsletter-input" placeholder="Your Email Address" required>
                        <button type="submit" class="newsletter-btn">SUBSCRIBE</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>About BlissBox</h5>
                    <p>BlissBox brings you carefully curated gifts for every occasion. We believe in the power of thoughtful gifting to create unforgettable moments and strengthen relationships.</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Shop</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('for.him') }}">For Him</a></li>
                        <li><a href="{{ route('for.her') }}">For Her</a></li>
                        <li><a href="{{ route('birthday') }}">Birthday</a></li>
                        <li><a href="{{ route('anniversary') }}">Anniversary</a></li>
                        <li><a href="{{ route('corporate') }}">Corporate</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Support</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>Newsletter</h5>
                    <p>Subscribe to get special offers, free giveaways, and exclusive deals.</p>
                    <form class="newsletter-form">
                        @csrf
                        <input type="email" class="newsletter-input" placeholder="Enter your email" required>
                        <button type="submit" class="newsletter-btn">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 BlissBox. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple cart functionality
        document.querySelectorAll('.btn-add-to-cart').forEach(button => {
            button.addEventListener('click', function(e) {
                const form = this.closest('form');
                if (form) {
                    // Show loading state
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
                    this.disabled = true;
                    
                    // Submit the form
                    setTimeout(() => {
                        form.submit();
                    }, 500);
                }
            });
        });

        // Auto-remove toast notifications after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.toast');
            toasts.forEach(toast => {
                setTimeout(() => {
                    toast.remove();
                }, 5000);
            });
        });

        // Update cart count dynamically (optional enhancement)
        function updateCartCount() {
            // This would typically make an AJAX call to get updated cart count
            // For now, we'll just reload the cart count from the session
            const cartCountElement = document.querySelector('.cart-count');
            if (cartCountElement) {
                // You could implement AJAX here to update without page reload
                // For simplicity, we'll rely on page reloads for now
            }
        }

        // Listen for cart updates (for future enhancements)
        document.addEventListener('cartUpdated', function() {
            updateCartCount();
        });
    </script>
</body>
</html>