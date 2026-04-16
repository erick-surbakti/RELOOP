<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Rename user_id → buyer_id (jika belum diganti)
            if (Schema::hasColumn('orders', 'user_id')) {
                $table->renameColumn('user_id', 'buyer_id');
            }

            // Rename total → total_amount (jika belum diganti)
            if (Schema::hasColumn('orders', 'total')) {
                $table->renameColumn('total', 'total_amount');
            }

            // Tambah kolom baru
            $table->unsignedBigInteger('seller_id')->nullable()->after('buyer_id');
            $table->string('shipping_method')->nullable()->after('status');
            $table->string('payment_method')->nullable()->after('shipping_method');
            $table->string('buyer_name')->nullable()->after('payment_method');
            $table->text('buyer_address')->nullable()->after('buyer_name');
            $table->string('buyer_city')->nullable()->after('buyer_address');
            $table->string('buyer_phone')->nullable()->after('buyer_city');

            $table->foreign('seller_id')->references('id')->on('users')->onDelete('set null');
        });

        // Fix order_items: rename quantity → qty agar cocok dengan Model
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'quantity')) {
                $table->renameColumn('quantity', 'qty');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['seller_id']);
            $table->dropColumn([
                'seller_id', 'shipping_method', 'payment_method',
                'buyer_name', 'buyer_address', 'buyer_city', 'buyer_phone',
            ]);

            if (Schema::hasColumn('orders', 'buyer_id')) {
                $table->renameColumn('buyer_id', 'user_id');
            }
            if (Schema::hasColumn('orders', 'total_amount')) {
                $table->renameColumn('total_amount', 'total');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'qty')) {
                $table->renameColumn('qty', 'quantity');
            }
        });
    }
};