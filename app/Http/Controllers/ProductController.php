<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display all products with filtering
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $search = $request->get('search');
        $category = $request->get('category');
        
        // Get all products from the model
        $allProducts = Product::getAllProducts();
        
        // Apply filters
        $filteredProducts = $allProducts;
        
        // Search filter
        if ($search) {
            $filteredProducts = $filteredProducts->filter(function($product) use ($search) {
                $name = $product['name'] ?? '';
                $description = $product['description'] ?? '';
                
                return stripos($name, $search) !== false || 
                       stripos($description, $search) !== false;
            });
        }
        
        // Category filter - FIXED SYNTAX
        if ($category && $category !== 'All Categories') {
            $filteredProducts = $filteredProducts->where('category', $category);
        }
        
        return view('products', [
            'filteredProducts' => $filteredProducts,
            'search' => $search,
            'currentCategory' => $category
        ]);
    }

    /**
     * Display products by category
     */
    public function category($category)
    {
        $categoryProducts = Product::getProductsByCategory($category);
        
        return view('products', [
            'filteredProducts' => $categoryProducts,
            'currentCategory' => $category
        ]);
    }

    /**
     * Show single product details
     */
    public function show($id)
    {
        $product = Product::getProductById($id);
        
        if (!$product) {
            abort(404, 'Product not found');
        }
        
        return view('product-detail', [
            'product' => $product
        ]);
    }

    /**
     * Specific category pages
     */
    public function forHim()
    {
        $products = Product::getProductsByCategory('For Him');
        
        return view('products', [
            'filteredProducts' => $products,
            'currentCategory' => 'For Him'
        ]);
    }

    public function forHer()
    {
        $products = Product::getProductsByCategory('For Her');
        
        return view('products', [
            'filteredProducts' => $products,
            'currentCategory' => 'For Her'
        ]);
    }

    public function birthday()
    {
        $products = Product::getProductsByCategory('Birthday');
        
        return view('products', [
            'filteredProducts' => $products,
            'currentCategory' => 'Birthday'
        ]);
    }

    public function anniversary()
    {
        $products = Product::getProductsByCategory('Anniversary');
        
        return view('products', [
            'filteredProducts' => $products,
            'currentCategory' => 'Anniversary'
        ]);
    }

    public function corporate()
    {
        $products = Product::getProductsByCategory('Corporate');
        
        return view('products', [
            'filteredProducts' => $products,
            'currentCategory' => 'Corporate'
        ]);
    }
}