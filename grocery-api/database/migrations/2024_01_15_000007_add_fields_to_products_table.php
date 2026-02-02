<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('discount_price', 10, 2)->nullable()->after('base_price');
            $table->date('discount_start')->nullable()->after('discount_price');
            $table->date('discount_end')->nullable()->after('discount_start');
            $table->decimal('tax_rate', 5, 2)->default(0)->after('discount_end');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['discount_price', 'discount_start', 'discount_end', 'tax_rate']);
        });
    }
};
