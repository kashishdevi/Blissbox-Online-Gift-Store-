<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category }} Gifts - BlissBox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e83e8c;
            --secondary-color: #6f42c1;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            box-shadow: 0 4px 15px rgba(232, 62, 140, 0.1);
            margin-bottom: 30px;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(232, 62, 140, 0.2);
        }
        
        .product-image {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }
        
        .price {
            color: var(--primary-color);
            font-weight: bold;
            font-size: 1.3rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #d62a7a);
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 25px;
        }
        
        .btn-wishlist {
            background: linear-gradient(135deg, var(--secondary-color), #5a32a3);
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 25px;
            color: white;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .action-buttons .btn {
            flex: 1;
        }

        /* Toast notification */
        .alert-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
            min-width: 300px;
        }
    </style>
</head>
<body>
    <!-- Include Navigation -->
    @include('partials.header')

    <!-- Toast Notifications -->
    @if(session('success'))
    <div class="alert-toast">
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="alert-toast">
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    <!-- Category Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">{{ $category }} Gifts</h1>
            <p class="lead">Discover the perfect {{ strtolower($category) }} gifts for your special moments</p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="h4">Found {{ $filteredProducts->count() }} gifts for {{ $category }}</h2>
                </div>
            </div>
            
            @if($filteredProducts->count() > 0)
            <div class="row g-4">
                @foreach($filteredProducts as $product)
                <div class="col-lg-3 col-md-6">
                    <div class="card product-card">
                        <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product['name'] }}</h5>
                            <p class="price">₹ {{ number_format($product['price'], 2) }}</p>
                            <p class="text-muted small">Sold By: {{ $product['seller'] }}</p>
                            <p class="card-text small">{{ Str::limit($product['description'] ?? 'A beautiful gift for special occasions', 80) }}</p>
                            
                            <div class="action-buttons">
                                <form action="{{ route('cart.add', $product['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </button>
                                </form>
                                <form action="{{ route('wishlist.add', $product['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-wishlist w-100">
                                        <i class="fas fa-heart me-2"></i>Wishlist
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-gift fa-4x text-muted mb-3"></i>
                <h3 class="text-muted">No gifts found for {{ $category }}</h3>
                <p class="text-muted">We're constantly adding new gifts. Please check back later!</p>
                <a href="{{ route('products') }}" class="btn btn-primary">Browse All Gifts</a>
            </div>
            @endif
        </div>
    </section>

    <!-- Include Footer -->
    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide toast notifications after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-toast .alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>