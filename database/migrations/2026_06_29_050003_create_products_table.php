<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->nullable()->unique();
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();
            // Giá lưu bằng số nguyên VND (đồng) để tránh sai số dấu phẩy động.
            $table->unsignedBigInteger('price')->default(0);
            $table->unsignedBigInteger('sale_price')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->enum('condition', ['new', 'used'])->default('new');
            $table->string('image')->nullable();   // ảnh chính: path trong storage hoặc URL đầy đủ
            $table->json('images')->nullable();     // gallery
            $table->json('specs')->nullable();      // thông số kỹ thuật (key => value)
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            // Trường SEO
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
