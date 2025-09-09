<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
    return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'price'       => 'required|numeric|min:0',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'category_id' => 'required|exists:categories,id', // ✅ Correct rule
    ]);

    $imageName = null;
    if ($request->hasFile('image')) {
        $imageName = $request->file('image')->store('products', 'public');
    }

    Product::create([
        'name'        => $request->name,
        'description' => $request->description,
        'price'       => $request->price,
        'image'       => $imageName,
        'category_id' => $request->category_id, // ✅ Save category
    ]);

    return redirect()->route('products.index')->with('success', '✅ Product created successfully.');
}
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Store new image
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $product->image,
        ]);

        return redirect()->route('products.index')->with('success', '✅ Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // ⚡ Soft Delete only (record will stay in DB with deleted_at)
        $product->delete();

        return redirect()->route('products.index')->with('success', '🗑️ Product moved to trash (soft deleted).');
    }


public function trash()
{
    // Sirf trashed products
    $products = Product::onlyTrashed()->paginate(10);

    return view('admin.products.trash', compact('products'));
}

public function restore($id)
{
    $product = Product::onlyTrashed()->findOrFail($id);
    $product->restore();

    return redirect()->route('products.trash')->with('success', 'Product restored successfully!');
}

public function forceDelete($id)
{
    $product = Product::onlyTrashed()->findOrFail($id);

    // Agar image hai to delete kar do
    if ($product->image && \Storage::disk('public')->exists($product->image)) {
        \Storage::disk('public')->delete($product->image);
    }

    $product->forceDelete();

    return redirect()->route('products.trash')->with('success', 'Product permanently deleted!');
}
}




