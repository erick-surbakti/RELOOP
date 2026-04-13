<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class RecommendationController extends Controller
{
    public function recommend(Request $request)
    {
        $request->validate([
            'style_input' => 'nullable|string|max:300',
        ]);

        $apiKey = config('services.groq.key');

        if (!$apiKey) {
            return response()->json(['error' => 'AI service is not configured.'], 503);
        }

        $user = Auth::user();

        // ── Gather context ──

        // 1. Available products (max 30, unsold only)
        $products = Product::where('is_sold', false)
            ->latest()
            ->take(30)
            ->get(['id', 'title', 'category', 'condition', 'size', 'brand', 'price', 'image'])
            ->map(fn($p) => [
                'id'        => $p->id,
                'title'     => $p->title,
                'category'  => $p->category,
                'condition' => $p->condition,
                'size'      => $p->size,
                'brand'     => $p->brand ?? 'Unknown',
                'price'     => (int) $p->price,
                'image'     => $p->image,
            ])->values()->toArray();

        // 2. Wishlist product IDs (from request — stored in localStorage)
        $wishlistIds = $request->input('wishlist_ids', []);
        $wishlistProducts = Product::whereIn('id', $wishlistIds)
            ->get(['id', 'title', 'category', 'brand'])
            ->toArray();

        // 3. User's own listed products (as past context)
        $userProducts = Product::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get(['title', 'category', 'brand'])
            ->toArray();

        // ── Build prompt ──
        $styleInput   = $request->input('style_input', '');
        $productList  = json_encode($products, JSON_UNESCAPED_UNICODE);
        $wishlistList = json_encode($wishlistProducts, JSON_UNESCAPED_UNICODE);
        $userList     = json_encode($userProducts, JSON_UNESCAPED_UNICODE);

        $prompt = <<<PROMPT
Kamu adalah fashion stylist AI untuk RELOOP, platform thrift fashion Indonesia.

DATA TERSEDIA:
- Produk yang dijual: {$productList}
- Wishlist user: {$wishlistList}
- Produk yang pernah dijual user: {$userList}
- Style preference user: "{$styleInput}"

TUGASMU:
Buat 3 outfit recommendation berdasarkan produk yang BENAR-BENAR ADA di daftar produk di atas.
Setiap outfit harus mengkombinasikan 2-3 item dari daftar produk tersebut.

PENTING: Hanya gunakan produk dari daftar "Produk yang dijual" di atas. Jangan mengarang produk.

Balas HANYA dengan JSON valid ini (tidak ada teks lain, tidak ada markdown):
{
  "outfits": [
    {
      "name": "Nama outfit (contoh: Street Casual Vibes)",
      "vibe": "Deskripsi singkat mood/vibe outfit ini (max 15 kata)",
      "occasion": "Cocok untuk apa (contoh: Weekend hangout, Campus daily)",
      "items": [
        {
          "id": 123,
          "title": "Judul produk",
          "category": "kategori",
          "price": 50000,
          "image": "url gambar atau null",
          "role": "peran dalam outfit (contoh: Main piece, Layer, Bottom)"
        }
      ],
      "styling_tip": "Tips styling singkat dalam bahasa Indonesia (max 20 kata)"
    }
  ]
}
PROMPT;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => 'llama-3.3-70b-versatile',
                'messages'    => [
                    ['role' => 'system', 'content' => 'Kamu adalah fashion stylist AI. Selalu balas dengan JSON valid saja, tanpa teks tambahan.'],
                    ['role' => 'user',   'content' => $prompt],
                ],
                'temperature' => 0.8,
                'max_tokens'  => 2048,
            ]);

            if ($response->failed()) {
                return response()->json(['error' => 'AI request failed'], $response->status());
            }

            $raw = $response->json('choices.0.message.content');

            // Strip markdown fences if present
            $clean = preg_replace('/```json\s*|\s*```/', '', $raw);
            $clean = trim($clean);

            $data = json_decode($clean, true);

            if (!$data || !isset($data['outfits'])) {
                return response()->json(['error' => 'Gagal memproses rekomendasi AI.'], 500);
            }

            return response()->json([
                'success' => true,
                'outfits' => $data['outfits'],
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menghubungi AI. Coba lagi.'], 500);
        }
    }
}