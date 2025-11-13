<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlissBox - Perfect Gifts for Every Occasion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e83e8c;
            --secondary-color: #6f42c1;
            --accent-color: #ffd166;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #333;
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--primary-color) !important;
            font-size: 1.8rem;
            font-family: 'Brush Script MT', cursive;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 120px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="rgba(255,255,255,0.1)"><polygon points="50,0 100,100 0,100"/></svg>');
            background-size: 100px 100px;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 40px;
            padding-bottom: 15px;
            font-weight: 700;
            color: var(--dark-color);
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--primary-color);
        }
        
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            box-shadow: 0 4px 15px rgba(232, 62, 140, 0.1);
            margin-bottom: 30px;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #f0f0f0;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(232, 62, 140, 0.2);
        }
        
        .product-image {
            height: 250px;
            object-fit: contain;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }
        
        .price {
            color: var(--primary-color);
            font-weight: bold;
            font-size: 1.3rem;
        }
        
        .seller {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #d62a7a);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(232, 62, 140, 0.4);
        }
        
        .btn-gift {
            background: linear-gradient(135deg, var(--secondary-color), #5a32a3);
            border: none;
            color: white;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-gift:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(111, 66, 193, 0.4);
            color: white;
        }
        
        .quantity-selector {
            width: 80px;
            display: inline-block;
            border-radius: 20px;
            text-align: center;
            border: 2px solid var(--primary-color);
        }
        
        footer {
            background: linear-gradient(135deg, var(--dark-color), #2c3e50);
            color: white;
            padding: 50px 0 20px;
        }
        
        .category-card {
            transition: transform 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-decoration: none;
            color: inherit;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            text-decoration: none;
            color: inherit;
        }
        
        .category-image {
            height: 200px;
            object-fit: cover;
        }
        
        .discount-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent-color);
            color: var(--dark-color);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .navbar {
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .search-box {
            max-width: 400px;
            border-radius: 25px;
            border: 2px solid #e9ecef;
            padding: 8px 20px;
        }

        .search-box:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(232, 62, 140, 0.25);
        }

        .feature-icon {
            padding: 25px;
            border-radius: 15px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            transition: all 0.3s ease;
            text-align: center;
            border: 2px solid transparent;
        }

        .feature-icon:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            background: white;
        }

        .feature-icon i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .occasion-badge {
            background: var(--secondary-color);
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .cart-count {
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -5px;
            right: -5px;
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-color) !important;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 600;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary-color);
            border-radius: 2px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-gift me-2"></i>BlissBox
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Home</a>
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
                <div class="d-flex align-items-center">
                    <div class="input-group search-box me-3">
                        <input type="text" class="form-control border-0" placeholder="Search for perfect gifts..." aria-label="Search">
                        <button class="btn btn-outline-secondary border-0" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <a href="#" class="nav-link position-relative me-3">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="#" class="nav-link position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-gift me-2"></i>BlissBox
                    </h5>
                    <p>Discover the perfect gift for every special moment in your life. We believe in the power of thoughtful gifting to create unforgettable moments.</p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="mb-3">Shop</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('for.him') }}" class="text-light text-decoration-none">For Him</a></li>
                        <li><a href="{{ route('for.her') }}" class="text-light text-decoration-none">For Her</a></li>
                        <li><a href="{{ route('birthday') }}" class="text-light text-decoration-none">Birthday</a></li>
                        <li><a href="{{ route('anniversary') }}" class="text-light text-decoration-none">Anniversary</a></li>
                        <li><a href="{{ route('corporate') }}" class="text-light text-decoration-none">Corporate</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="mb-3">Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('contact') }}" class="text-light text-decoration-none">Contact Us</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Shipping Info</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Returns</a></li>
                        <li><a href="#" class="text-light text-decoration-none">FAQs</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="mb-3">Newsletter</h5>
                    <p>Subscribe to get special offers, free giveaways, and exclusive deals.</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email">
                        <button class="btn btn-primary" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2023 BlissBox. All rights reserved. | Crafted with <i class="fas fa-heart text-danger"></i> for special moments</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Shopping Cart functionality for BlissBox
        class BlissBoxCart {
            constructor() {
                this.items = [];
                this.loadFromStorage();
                this.updateCartCount();
            }

            addItem(product, quantity = 1) {
                const existingItem = this.items.find(item => item.id === product.id);
                
                if (existingItem) {
                    existingItem.quantity += quantity;
                } else {
                    this.items.push({
                        id: product.id,
                        name: product.name,
                        price: product.price,
                        image: product.image,
                        seller: product.seller,
                        quantity: quantity
                    });
                }
                
                this.saveToStorage();
                this.updateCartCount();
                this.showAddToCartMessage(product.name, quantity);
            }

            removeItem(productId) {
                this.items = this.items.filter(item => item.id !== productId);
                this.saveToStorage();
                this.updateCartCount();
            }

            getTotalItems() {
                return this.items.reduce((total, item) => total + item.quantity, 0);
            }

            getTotalPrice() {
                return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
            }

            updateCartCount() {
                const cartCountElement = document.getElementById('cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = this.getTotalItems();
                }
            }

            showAddToCartMessage(productName, quantity) {
                // Create toast notification
                const toast = document.createElement('div');
                toast.className = 'alert alert-success position-fixed top-0 end-0 m-3';
                toast.style.zIndex = '1050';
                toast.style.borderRadius = '15px';
                toast.style.border = 'none';
                toast.style.background = 'linear-gradient(135deg, var(--primary-color), var(--secondary-color))';
                toast.style.color = 'white';
                toast.innerHTML = `
                    <i class="fas fa-gift me-2"></i>
                    <strong>${quantity} x ${productName}</strong> added to your gift cart!
                `;
                document.body.appendChild(toast);

                // Remove toast after 3 seconds
                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }

            saveToStorage() {
                localStorage.setItem('blissbox_cart', JSON.stringify(this.items));
            }

            loadFromStorage() {
                const savedCart = localStorage.getItem('blissbox_cart');
                if (savedCart) {
                    this.items = JSON.parse(savedCart);
                }
            }
        }

        // Initialize cart when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            window.blissBoxCart = new BlissBoxCart();

            // Add to cart functionality
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const product = {
                        id: this.getAttribute('data-id'),
                        name: this.getAttribute('data-product'),
                        price: parseFloat(this.getAttribute('data-price')),
                        image: this.getAttribute('data-image'),
                        seller: this.getAttribute('data-seller') || 'BlissBox'
                    };
                    
                    const quantity = this.parentElement.querySelector('.quantity-selector') ? 
                                    parseInt(this.parentElement.querySelector('.quantity-selector').value) : 1;
                    
                    window.blissBoxCart.addItem(product, quantity);
                    
                    // Add animation to cart icon
                    const cartIcon = document.querySelector('.fa-shopping-cart');
                    cartIcon.style.transform = 'scale(1.3)';
                    setTimeout(() => {
                        cartIcon.style.transform = 'scale(1)';
                    }, 300);
                });
            });

            // Update active nav link
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>