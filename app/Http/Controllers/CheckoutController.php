<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $productId = $request->query('product_id');

        if (!$productId) {
            return redirect()->route('home')
                             ->with('error', 'No product selected.');
        }

        $product = Product::find($productId);

        if (!$product) {
            return redirect()->route('home')
                             ->with('error', 'Product not found.');
        }

        if ($product->is_sold) {
            return redirect()->route('home')
                             ->with('error', 'This product is already sold.');
        }

        $items = [[
            'id'    => $product->id,
            'title' => $product->title,
            'price' => $product->price,
            'qty'   => 1,
            'image' => $product->image,
        ]];

        $total = $product->price;

        return view('checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        // For now, just show success message
        return redirect()->route('home')
                         ->with('success', 'Pesanan berhasil dibuat! Terima kasih ❤️');
    }
}