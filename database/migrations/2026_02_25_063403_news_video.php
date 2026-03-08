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
        Schema::create('video_newses', function (Blueprint $table) {
            $table->id();

            $table->date('news_date')->nullable();
            $table->tinyInteger('news_type')->default(false)->unsigned()->nullable();
            $table->integer('category')->nullable();
            $table->integer('division')->nullable();
            $table->integer('district')->nullable();

            $table->string('title', 255);
            $table->string('sub_title', 255)->nullable();
            $table->text('video_link')->nullable();
            $table->string('file_name', 25);

            $table->integer('view_count')->default(0)->unsigned()->nullable();
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Composite Indexes (Performance Optimized)
            |--------------------------------------------------------------------------
            */

            // For Title
            $table->fullText('title');

            // For breaking / top news by type
            $table->index(
                ['is_active', 'news_type', 'news_date'],
                'news_active_type_date_idx'
            );

            // For category wise listing
            $table->index(
                ['is_active', 'category', 'news_date'],
                'news_active_category_date_idx'
            );

            // For district wise listing
            $table->index(
                ['is_active', 'district', 'news_date'],
                'news_active_district_date_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_newses');
    }
};
