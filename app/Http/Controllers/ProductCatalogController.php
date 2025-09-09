<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductCatalogController extends Controller
{
    /**
     * Show all products (with categories on sidebar)
     */
    public function index()
    {
        

        // Saare products with category
        $products = Product::with('category')->latest()->paginate(12);

        return view('shop.index', compact('products'));
    }
    // Category sidebar page (all products by default)
    public function categories()
    {
        $categories = Category::with(['children', 'products'])->whereNull('parent_id')->get();
        $products   = Product::latest()->paginate(9);

        return view('shop.category', compact('categories', 'products'));
    }

    /**
     * Show products by category (main OR sub)
     */
    public function category(Category $category)
    {
        // Agar category parent hai (children exist karte hain)
        if ($category->children->count() > 0) {
            $products = Product::whereIn('category_id', $category->children->pluck('id'))
                               ->orWhere('category_id', $category->id)
                               ->latest()
                               ->paginate(12);
        } else {
            // Agar subcategory hai to sirf uske products
            $products = $category->products()->latest()->paginate(12);
        }

        $categories = Category::with('children')->whereNull('parent_id')->get();

        return view('shop.index', compact('categories', 'products', 'category'));
    }

    /**
     * Show single product details
     */
    public function show(Product $product)
    {
        $categories = Category::with('children')->whereNull('parent_id')->get();

        return view('shop.product-detail', compact('product', 'categories'));
    }
}
