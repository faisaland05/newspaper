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
        Schema::create('newses', function (Blueprint $table) {
            $table->id();
            
            $table->date('news_date')->nullable();
            $table->tinyInteger('news_type')->unsigned()->nullable(); // 1=Breaking, 2=Top, 3=Latest, 4=Featured, 5=General
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete(); // Business, Politics, Sports, etc.
            $table->foreignId('sub_category_id')->nullable()->constrained('sub_categories')->nullOnDelete(); // Optional: for sub-categories
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete(); // Specific reporter/byline
            
            $table->string('title', 255);
            $table->string('sub_title', 255)->nullable();
            $table->string('slug', 255)->unique(); // SEO-friendly URL
            $table->string('meta_title', 255)->nullable(); // SEO meta title
            $table->string('meta_description', 500)->nullable(); // SEO meta description
            $table->string('meta_keywords', 500)->nullable(); // SEO keywords
            
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('like_count')->default(0);
            $table->unsignedInteger('share_count')->default(0);
            
            $table->unsignedTinyInteger('banar')->nullable(); // null=No Banner, 1=Large Banner, 2=Small Banner
            $table->boolean('is_active')->default(true);
            $table->boolean('is_scheduled')->default(false); // For scheduled posts
            $table->timestamp('scheduled_at')->nullable(); // Schedule publish time
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes(); // Add soft deletes for safety
            
            $table->timestamps();
            
            // Indexes
            $table->fullText(['title', 'sub_title']); // For searching
            $table->unique('slug');
            
            // For different news type listings
            $table->index(['is_active', 'news_type', 'news_date'], 'news_active_type_date_idx');            
            // For category wise listing
            $table->index(['is_active', 'category_id', 'news_date'], 'news_active_category_date_idx');            
            // For district wise listing
            $table->index(['is_active', 'district_id', 'news_date'], 'news_active_district_date_idx');            
            // For scheduled posts
            $table->index('scheduled_at');
        });
        


        // Schema::create('newses', function (Blueprint $table) {
        //     $table->id();

        //     $table->date('news_date')->nullable();
        //     $table->tinyInteger('news_type')->default(false)->unsigned()->nullable();
        //     $table->integer('category')->nullable();
        //     $table->integer('division')->nullable();
        //     $table->integer('district')->nullable();

        //     $table->string('title', 255);
        //     $table->string('sub_title', 255)->nullable();

        //     $table->unsignedInteger('view_count')->default(0);
        //     $table->boolean('is_featured')->default(true);
        //     $table->boolean('is_active')->default(true);

        //     $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        //     $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

        //     $table->timestamps();

        //     /*
        //     |--------------------------------------------------------------------------
        //     | Composite Indexes (Performance Optimized)
        //     |--------------------------------------------------------------------------
        //     */

        //     // For Title
        //     $table->fullText('title');

        //     // For breaking / top news by type
        //     $table->index(
        //         ['is_active', 'news_type', 'news_date'],
        //         'news_active_type_date_idx'
        //     );

        //     // For category wise listing
        //     $table->index(
        //         ['is_active', 'category', 'news_date'],
        //         'news_active_category_date_idx'
        //     );

        //     // For district wise listing
        //     $table->index(
        //         ['is_active', 'district', 'news_date'],
        //         'news_active_district_date_idx'
        //     );
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newses');
    }
};
