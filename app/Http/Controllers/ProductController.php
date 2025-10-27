<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        
        return view('product', compact('products', 'categories'));
    }

    /**
     * Display the specified product.
     */
    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        
        return view('product-detail', compact('product'));
    }

    /**
     * Filter products by category.
     */
    public function filterByCategory($categoryId)
    {
        $products = Product::with('category')->where('category_id', $categoryId)->get();
        $categories = Category::all();
        $selectedCategory = Category::find($categoryId);
        
        return view('product', compact('products', 'categories', 'selectedCategory'));
    }
}
