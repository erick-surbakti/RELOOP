@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#050504] text-zinc-100 font-sans selection:bg-[#d4af37] selection:text-black pb-20">
    
    <div class="max-w-6xl mx-auto px-6 py-16">
        
        <!-- Header Section -->
        <div class="mb-12 border-b border-zinc-800 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-4xl md:text-5xl font-serif text-[#f0ede8] font-light tracking-tight mb-2">
                    Pesanan Saya
                </h1>
                <p class="text-zinc-500 text-sm tracking-wide">
                    Riwayat transaksi dan status pengiriman.
                </p>
            </div>
            <!-- Optional Action Button -->
            <a href="{{ route('home') }}" class="text-xs font-bold tracking-widest text-[#d4af37] hover:text-white uppercase transition-colors flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali Belanja
            </a>
        </div>

        @if($orders->isEmpty())
            <!-- Empty State: Premium & Minimal -->
            <div class="bg-zinc-900/30 border border-zinc-800/50 rounded-3xl p-20 text-center flex flex-col items-center justify-center min-h-[400px]">
                <div class="w-24 h-24 rounded-full bg-zinc-900 border border-zinc-800 flex items-center justify-center mb-8 text-zinc-600 shadow-2xl shadow-black">
                    <i class="fa-regular fa-box-open text-4xl"></i>
                </div>
                <h2 class="text-2xl font-serif text-white mb-3">Belum Ada Pesanan</h2>
                <p class="text-zinc-500 max-w-sm mx-auto leading-relaxed">
                    Pesanan dari pembeli akan muncul di sini. Mulai berjualan untuk melihat riwayatnya.
                </p>
            </div>
        @else
            <!-- Orders Table -->
            <div class="bg-zinc-900/50 border border-zinc-800 rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-zinc-900/80 border-b border-zinc-800">
                                <th class="p-6 text-xs font-bold text-zinc-500 uppercase tracking-widest w-1/6">Order ID</th>
                                <th class="p-6 text-xs font-bold text-zinc-500 uppercase tracking-widest">Produk</th>
                                <th class="p-6 text-xs font-bold text-zinc-500 uppercase tracking-widest text-right">Total</th>
                                <th class="p-6 text-xs font-bold text-zinc-500 uppercase tracking-widest text-right">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/50">
                            @foreach($orders as $order)
                                <tr class="group hover:bg-zinc-800/30 transition-colors duration-200">
                                    <!-- ID -->
                                    <td class="p-6">
                                        <span class="text-zinc-100 font-mono text-sm group-hover:text-[#d4af37] transition-colors">
                                            #{{ $order->id }}
                                        </span>
                                    </td>

                                    <!-- Products -->
                                    <td class="p-6">
                                        <div class="text-sm text-zinc-300 space-y-1">
                                            @foreach($order->items as $item)
                                                <div class="flex items-center gap-2">
                                                    <div class="w-1.5 h-1.5 rounded-full bg-zinc-700"></div>
                                                    <span>{{ $item->product->name ?? '-' }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>

                                    <!-- Total -->
                                    <td class="p-6 text-right">
                                        <span class="font-serif text-xl text-[#d4af37] font-medium">
                                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <!-- Date -->
                                    <td class="p-6 text-right">
                                        <span class="text-zinc-500 text-sm font-medium">
                                            {{ $order->created_at->format('d M Y') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection