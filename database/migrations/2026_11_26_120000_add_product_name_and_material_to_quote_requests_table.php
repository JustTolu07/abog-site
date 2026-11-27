<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quote_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('quote_requests', 'product_name')) {
                $table->string('product_name')->nullable();
            }
            if (!Schema::hasColumn('quote_requests', 'material')) {
                $table->string('material')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('quote_requests', function (Blueprint $table) {
            foreach (['product_name', 'material'] as $c) {
                if (Schema::hasColumn('quote_requests', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
