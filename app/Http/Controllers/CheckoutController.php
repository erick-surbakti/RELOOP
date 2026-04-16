<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    /**
     * Tampilkan halaman checkout
     */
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

        // Buyer tidak boleh beli produknya sendiri
        if ($product->user_id === Auth::id()) {
            return redirect()->route('home')
                             ->with('error', 'Kamu tidak bisa membeli produk milikmu sendiri.');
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

    /**
     * Simpan order ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'address'         => 'required|string|max:500',
            'city'            => 'required|string|max:100',
            'phone'           => 'required|string|max:20',
            'shipping_method' => 'required|string',
            'payment_method'  => 'required|string',
            'product_id'      => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Double-check produk belum terjual
        if ($product->is_sold) {
            return redirect()->route('home')
                             ->with('error', 'Maaf, produk ini sudah terjual.');
        }

        // Buyer tidak boleh beli produknya sendiri
        if ($product->user_id === Auth::id()) {
            return redirect()->route('home')
                             ->with('error', 'Kamu tidak bisa membeli produk milikmu sendiri.');
        }

        DB::transaction(function () use ($request, $product) {

            // 1. Buat Order
            $order = Order::create([
                'buyer_id'        => Auth::id(),
                'seller_id'       => $product->user_id,
                'total_amount'    => $product->price,
                'status'          => 'pending',
                'shipping_method' => $request->shipping_method,
                'payment_method'  => $request->payment_method,
                'buyer_name'      => $request->name,
                'buyer_address'   => $request->address,
                'buyer_city'      => $request->city,
                'buyer_phone'     => $request->phone,
            ]);

            // 2. Buat Order Item
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'qty'        => 1,
                'price'      => $product->price,
            ]);

            // 3. Tandai produk sebagai terjual
            $product->update(['is_sold' => true]);
        });

        return redirect()->route('home')
                         ->with('success', 'Pesanan berhasil dibuat! Terima kasih ❤️');
    }
}