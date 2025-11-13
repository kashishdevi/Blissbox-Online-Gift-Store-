<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - BlissBox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.header')
    
    <div class="container py-5">
        <h1>My Wishlist</h1>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(empty($wishlist))
            <div class="text-center py-5">
                <h3>Your wishlist is empty</h3>
                <a href="{{ route('products') }}" class="btn btn-primary">Browse Products</a>
            </div>
        @else
            <div class="row">
                @foreach($wishlist as $id => $item)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ $item['image'] }}" class="card-img-top" alt="{{ $item['name'] }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item['name'] }}</h5>
                            <p class="card-text">₹{{ number_format($item['price'], 2) }}</p>
                            <form action="{{ route('wishlist.moveToCart', $id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">Add to Cart</button>
                            </form>
                            <form action="{{ route('wishlist.remove', $id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>