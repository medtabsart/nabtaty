<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['seller', 'category', 'images'])->where('status', 'active');
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        $products = $query->latest()->paginate(12);
        $categories = Category::withCount('products')->get();
        
        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['seller', 'category', 'images'])->findOrFail($id);
        
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->with(['seller', 'category', 'images'])
            ->take(4)
            ->get();
            
        return view('products.show', compact('product', 'relatedProducts'));
    }
}
