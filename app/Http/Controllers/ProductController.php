<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'size'        => 'required|string|max:20',
            'condition'   => 'required|string|max:50',
            'price'       => 'required|numeric|min:1000',
            'description' => 'nullable|string|max:500',
            'brand'       => 'nullable|string|max:100',
            'city'        => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'category'    => strtolower($request->category),
            'condition'   => $request->condition,
            'size'        => $request->size,
            'brand'       => $request->brand,
            'image'       => $imagePath ? Storage::url($imagePath) : null,
            'is_sold'     => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dipublikasikan!',
            'product' => $product,
        ], 201);
    }

    /**
     * Mark product as sold.
     */
    public function markSold(Product $product)
    {
        // Only owner can mark as sold
        if ($product->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $product->update(['is_sold' => true]);

        return response()->json(['success' => true, 'message' => 'Barang ditandai terjual.']);
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Delete image from storage
        if ($product->image) {
            $path = str_replace('/storage/', '', $product->image);
            Storage::disk('public')->delete($path);
        }

        $product->delete();

        return response()->json(['success' => true, 'message' => 'Barang berhasil dihapus.']);
    }
        /**
     * Update a product (seller can edit price, title, etc.)
     */
    public function update(Request $request, Product $product)
    {
        // Only the owner can edit
        if ($product->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Cannot edit sold items
        if ($product->is_sold) {
            return response()->json(['success' => false, 'message' => 'Barang sudah terjual, tidak bisa diedit'], 422);
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:1000',
            'condition'   => 'required|in:Like New,Excellent,Good,Well Worn',
            'size'        => 'required|string|max:20',
            'brand'       => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'category'    => 'nullable|string|max:100',
        ]);

        $product->update([
            'title'       => $request->title,
            'price'       => $request->price,
            'condition'   => $request->condition,
            'size'        => $request->size,
            'brand'       => $request->brand,
            'description' => $request->description,
            'category'    => $request->category,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil diupdate!',
            'product' => $product
        ]);
    }

    public function show(Product $product)
    {
        // Only owner can view/edit their own product
        if ($product->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json($product);
    }
}