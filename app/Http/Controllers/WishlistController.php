<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);
        return view('pages.wishlist', compact('wishlist'));
    }

    public function add($productId)
    {
        $product = Product::getProductById($productId);
        
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found!');
        }

        $wishlist = session()->get('wishlist', []);

        // Check if product already in wishlist
        if (!isset($wishlist[$productId])) {
            $wishlist[$productId] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'] ?? '/images/placeholder.jpg',
                'category' => $product['category']
            ];

            session()->put('wishlist', $wishlist);

            if (request()->is('wishlist/add/*')) {
                return redirect()->route('wishlist')->with('success', 'Product added to wishlist!');
            }

            return redirect()->back()->with('success', 'Product added to wishlist!');
        }

        return redirect()->back()->with('info', 'Product already in wishlist!');
    }

    public function remove($id)
    {
        $wishlist = session()->get('wishlist', []);
        
        if (isset($wishlist[$id])) {
            unset($wishlist[$id]);
            session()->put('wishlist', $wishlist);
            return redirect()->route('wishlist')->with('success', 'Product removed from wishlist!');
        }

        return redirect()->route('wishlist')->with('error', 'Product not found in wishlist!');
    }

    public function moveToCart($id)
    {
        $wishlist = session()->get('wishlist', []);
        
        if (isset($wishlist[$id])) {
            // Add to cart
            $cart = session()->get('cart', []);
            $product = $wishlist[$id];
            
            if (isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => 1
                ];
            }
            
            session()->put('cart', $cart);
            
            // Remove from wishlist
            unset($wishlist[$id]);
            session()->put('wishlist', $wishlist);
            
            return redirect()->route('wishlist')->with('success', 'Product moved to cart!');
        }

        return redirect()->route('wishlist')->with('error', 'Product not found in wishlist!');
    }
}