<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - BlissBox</title>
    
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
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .filters-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: none;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            line-height: 1.3;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 10px;
        }
        
        .seller-info {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .product-description {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }
        
        .btn-add-cart {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
            cursor: pointer;
        }
        
        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-wishlist {
            background: transparent;
            border: 2px solid #e74c3c;
            color: #e74c3c;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
            cursor: pointer;
        }
        
        .btn-wishlist:hover {
            background: #e74c3c;
            color: white;
            transform: translateY(-2px);
        }
        
        .results-count {
            color: #6c757d;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        
        .no-products {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .no-products i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }

        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .badge-featured {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            color: #000;
            font-weight: bold;
        }

        .badge-popular {
            background: linear-gradient(135deg, #e74c3c, #ff6b6b);
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Simple Header -->
    <header class="bg-dark text-white py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0">BlissBox</h1>
                <nav>
                    <a href="{{ route('home') }}" class="text-white text-decoration-none me-3">Home</a>
                    <a href="{{ route('products') }}" class="text-white text-decoration-none me-3">Products</a>
                    <a href="{{ route('cart') }}" class="text-white text-decoration-none">
                        <i class="fas fa-shopping-cart"></i> Cart
                    </a>
                </nav>
            </div>
        </div>
    </header>
    
    <div class="container">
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
        
        <!-- Filters and Search Section -->
        <div class="filters-section">
            <form action="{{ route('products') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search Products</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Search for perfect gifts..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="category" class="form-label">Filter by Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">All Categories</option>
                        <option value="For Him" {{ request('category') == 'For Him' ? 'selected' : '' }}>For Him</option>
                        <option value="For Her" {{ request('category') == 'For Her' ? 'selected' : '' }}>For Her</option>
                        <option value="Birthday" {{ request('category') == 'Birthday' ? 'selected' : '' }}>Birthday</option>
                        <option value="Anniversary" {{ request('category') == 'Anniversary' ? 'selected' : '' }}>Anniversary</option>
                        <option value="Corporate" {{ request('category') == 'Corporate' ? 'selected' : '' }}>Corporate</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </div>
            </form>
        </div>
        
        <!-- Results Count -->
        <div class="results-count">
            @if(isset($filteredProducts) && $filteredProducts->count() > 0)
                <strong>Found {{ $filteredProducts->count() }} gifts</strong>
                @if(request('search'))
                    for "{{ request('search') }}"
                @endif
                @if(request('category'))
                    in {{ request('category') }}
                @endif
            @endif
        </div>
        
        <!-- Products Grid -->
        @if(isset($filteredProducts) && $filteredProducts->count() > 0)
            <div class="products-grid">
                @foreach($filteredProducts as $product)
                    <div class="product-card">
                        <img src="{{ $product['image'] ?? '/images/placeholder.jpg' }}" 
                             alt="{{ $product['name'] }}" 
                             class="product-image">
                        <div class="product-info">
                            <h3 class="product-title">{{ $product['name'] }}</h3>
                            
                            <!-- Product badges -->
                            <div class="mb-2">
                                @if(($product['featured'] ?? false))
                                    <span class="badge bg-warning me-2">Featured</span>
                                @endif
                                @if(($product['popular'] ?? false))
                                    <span class="badge bg-danger">Popular</span>
                                @endif
                            </div>
                            
                            <div class="product-price">₨ {{ number_format($product['price'], 2) }}</div>
                            <div class="seller-info">
                                <i class="fas fa-store me-1"></i>Sold By: {{ $product['seller'] ?? 'BlissBox' }}
                            </div>
                            <p class="product-description">
                                {{ $product['description'] ?? 'Beautiful gift for your loved ones.' }}
                            </p>
                            
                            <div class="product-actions">
                                <!-- Add to Cart Button -->
                                <form action="{{ route('cart.add', $product['id']) }}" method="POST" class="cart-form">
                                    @csrf
                                    <button type="submit" class="btn-add-cart">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </button>
                                </form>
                                
                                <!-- Add to Wishlist Button -->
                                <form action="{{ route('wishlist.add', $product['id']) }}" method="POST" class="wishlist-form">
                                    @csrf
                                    <button type="submit" class="btn-wishlist">
                                        <i class="fas fa-heart me-2"></i>Wishlist
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-products">
                <i class="fas fa-search"></i>
                <h3>No products found</h3>
                <p class="mb-4">Try adjusting your search terms or browse all categories.</p>
                <a href="{{ route('products') }}" class="btn btn-primary">
                    <i class="fas fa-sync-alt me-2"></i>Reset Filters
                </a>
            </div>
        @endif
    </div>

    <!-- Simple Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2024 BlissBox. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Products page loaded successfully');
            
            // Add to cart functionality
            document.querySelectorAll('.cart-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const button = this.querySelector('.btn-add-cart');
                    
                    // Show loading state
                    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
                    button.classList.add('loading');
                    
                    // Submit the form after a brief delay to show loading state
                    setTimeout(() => {
                        this.submit();
                    }, 500);
                });
            });
            
            // Add to wishlist functionality
            document.querySelectorAll('.wishlist-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const button = this.querySelector('.btn-wishlist');
                    
                    // Show loading state
                    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
                    button.classList.add('loading');
                    
                    // Submit the form after a brief delay to show loading state
                    setTimeout(() => {
                        this.submit();
                    }, 500);
                });
            });
            
            // Auto-submit category filter on change
            document.getElementById('category')?.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</body>
</html>