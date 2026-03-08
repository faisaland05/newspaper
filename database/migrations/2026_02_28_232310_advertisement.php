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
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->date('ad_start')->nullable();
            $table->date('ad_end')->nullable();
            $table->tinyInteger('ad_type')->default(false)->unsigned()->nullable();
            $table->unsignedTinyInteger('category')->nullable();//in which page add will run

            $table->string('title', 255)->nullable();
            $table->string('sub_title', 255)->nullable();
            $table->string('file_type')->nullable(); // image or video
            $table->string('file_name', 50)->nullable();
            $table->text('ad_link')->nullable();
    
            $table->boolean('order')->default(true);
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
