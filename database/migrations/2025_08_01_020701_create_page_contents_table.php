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
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('page_key'); // welcome, about, contact, etc.
            $table->string('section_key'); // hero, features, testimonials, etc.
            $table->string('content_key'); // title, subtitle, description, image, etc.
            $table->text('content_value')->nullable();
            $table->string('content_type')->default('text'); // text, textarea, image, rich_text, color
            $table->string('label');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['page_key', 'section_key']);
            $table->unique(['page_key', 'section_key', 'content_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_contents');
    }
};
