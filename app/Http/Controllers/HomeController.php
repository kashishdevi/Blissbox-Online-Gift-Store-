<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Example: Get featured products for home page
        $featuredProducts = Product::where('featured', true)->take(8)->get();
        $categories = Category::all();
        
        return view('home', compact('featuredProducts', 'categories'));
    }

    public function category($category)
    {
        // Your category logic here
        $category = Category::where('slug', $category)->firstOrFail();
        $products = Product::where('category_id', $category->id)->get();
        
        return view('category', compact('category', 'products'));
    }

    public function product($id)
    {
        // Your product detail logic here
        $product = Product::findOrFail($id);
        
        return view('product', compact('product'));
    }

    public function search(Request $request)
    {
        // Your search logic here
        $query = $request->input('query');
        $products = Product::where('name', 'like', "%{$query}%")
                          ->orWhere('description', 'like', "%{$query}%")
                          ->get();
        
        return view('search', compact('products', 'query'));
    }
}