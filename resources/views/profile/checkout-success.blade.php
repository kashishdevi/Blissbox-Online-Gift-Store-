<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - BlissBox</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .success-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .success-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        
        .success-icon {
            color: #28a745;
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .order-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }
    </style>
</head>
<body>
    @include('partials.header')
    
    <div class="container success-container">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h1 class="mb-3">Thank You for Your Order!</h1>
            
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    <i class="fas fa-check me-2"></i>{{ session('success') }}
                </div>
            @endif
            
            <div class="order-details">
                <h5 class="mb-3">Order Details</h5>
                <p><strong>Order Number:</strong> {{ session('order_number', 'BB' . now()->format('YmdHis')) }}</p>
                <p><strong>Customer Name:</strong> {{ session('customer_name', 'Customer') }}</p>
                <p><strong>Order Date:</strong> {{ now()->format('F j, Y') }}</p>
                <p><strong>Status:</strong> <span class="badge bg-success">Confirmed</span></p>
            </div>
            
            <p class="lead mb-4">Your order has been confirmed and will be shipped within 2-3 business days.</p>
            
            <div class="whats-next mb-4">
                <h6 class="mb-3">What's Next?</h6>
                <div class="row text-start">
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-envelope text-primary me-2"></i>Order confirmation email
                    </div>
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-shipping-fast text-primary me-2"></i>Shipping notification
                    </div>
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-box text-primary me-2"></i>Package delivery
                    </div>
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-star text-primary me-2"></i>Product review
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <a href="{{ route('products') }}" class="btn btn-primary btn-lg me-md-2">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-home me-2"></i>Back to Home
                </a>
            </div>
            
            <div class="mt-4">
                <small class="text-muted">
                    Need help? <a href="{{ route('contact') }}">Contact our support team</a>
                </small>
            </div>
        </div>
    </div>

    @include('partials.footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>