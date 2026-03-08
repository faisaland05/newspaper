<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('news_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->constrained('newses')->cascadeOnDelete();
            $table->string('file_name', 255); // Increase length
            $table->string('file_path', 500); // Store full path
            $table->string('alt_text', 255)->nullable(); // Image alt text for SEO
            $table->string('caption', 500)->nullable(); // Image caption
            $table->unsignedTinyInteger('sort_order')->default(0); // For image ordering
            $table->boolean('is_primary')->default(false); // Main/featured image
            
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            $table->index(['news_id', 'is_primary', 'is_active']);
            $table->index(['news_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_images');
    }
};
