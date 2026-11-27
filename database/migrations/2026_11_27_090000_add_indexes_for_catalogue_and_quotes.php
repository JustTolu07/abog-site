<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index(['active', 'display_order'], 'categories_active_order_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['published', 'category_id', 'display_order'], 'products_published_cat_order_idx');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->index(['product_id', 'sort_order'], 'product_images_product_order_idx');
        });

        Schema::table('quote_requests', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'quote_requests_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $t) => $t->dropIndex('categories_active_order_idx'));
        Schema::table('products', fn (Blueprint $t) => $t->dropIndex('products_published_cat_order_idx'));
        Schema::table('product_images', fn (Blueprint $t) => $t->dropIndex('product_images_product_order_idx'));
        Schema::table('quote_requests', fn (Blueprint $t) => $t->dropIndex('quote_requests_status_created_idx'));
    }
};
