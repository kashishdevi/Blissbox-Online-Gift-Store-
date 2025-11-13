<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('pages.cart', compact('cart', 'total'));
    }

    public function add($productId)
    {
        $allProducts = $this->getAllProducts();
        $product = collect($allProducts)->firstWhere('id', $productId);
        
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found!');
        }

        $cart = session('cart', []);
        
        // Check if product already in cart
        $existingItemIndex = null;
        foreach ($cart as $index => $item) {
            if ($item['id'] == $productId) {
                $existingItemIndex = $index;
                break;
            }
        }
        
        if ($existingItemIndex !== null) {
            // Update quantity
            $cart[$existingItemIndex]['quantity'] += 1;
        } else {
            // Add new item
            $cart[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id)
    {
        $cart = session('cart', []);
        
        foreach ($cart as &$item) {
            if ($item['id'] == $id) {
                $item['quantity'] = $request->quantity;
                break;
            }
        }

        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Cart updated!');
    }

    public function remove($id)
    {
        $cart = session('cart', []);
        $cart = array_filter($cart, function($item) use ($id) {
            return $item['id'] != $id;
        });

        // Reindex array after filtering
        $cart = array_values($cart);

        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        session(['cart' => []]);

        return redirect()->route('cart')->with('success', 'Cart cleared!');
    }

    public function checkout()
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('pages.checkout', compact('cart', 'total'));
    }

    public function processCheckout(Request $request)
    {
        // Here you would typically process the payment
        // For now, we'll just clear the cart and show success
        
        session(['cart' => []]);
        
        return redirect()->route('checkout.success');
    }

    public function checkoutSuccess()
    {
        return view('pages.checkout_success');
    }

    private function getAllProducts()
    {
        // Use the same product data as your PageController
        $pageController = new PageController();
        return $pageController->getAllProducts();
    }
}