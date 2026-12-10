<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 300);
            $table->string('slug')->unique();
            $table->string('subtitle', 300)->nullable();
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->string('isbn', 30)->nullable();
            $table->unsignedSmallInteger('published_year')->nullable();
            $table->string('edition', 50)->nullable();
            $table->unsignedInteger('page_count')->nullable();
            $table->string('language', 30)->default('Indonesia');
            $table->string('excerpt', 500)->nullable();
            $table->longText('description')->nullable();
            $table->longText('table_of_contents')->nullable();
            $table->string('cover_path')->nullable();          // disk public
            $table->string('file_path')->nullable();           // disk private
            $table->string('preview_path')->nullable();        // disk private (pratinjau terbatas)
            $table->string('file_format', 10)->default('PDF');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedSmallInteger('preview_pages')->default(5);
            $table->enum('access_mode', ['read_only', 'read_download', 'restricted'])->default('read_only');
            $table->boolean('restricted_allow_download')->default(false);
            $table->enum('availability', ['available', 'coming_soon', 'unavailable'])->default('available');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedBigInteger('views')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'published_year']);
        });

        Schema::create('book_category_relations', function (Blueprint $table) {
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_category_id')->constrained()->cascadeOnDelete();
            $table->primary(['book_id', 'book_category_id']);
        });

        Schema::create('book_user_access', function (Blueprint $table) {
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('granted_at')->nullable();
            $table->primary(['book_id', 'user_id']);
        });

        Schema::create('book_reading_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('last_page')->default(1);
            $table->unsignedInteger('total_pages')->nullable();
            $table->unsignedInteger('read_count')->default(1);
            $table->timestamp('last_read_at')->nullable()->index();
            $table->timestamps();
            $table->unique(['user_id', 'book_id']);
        });

        Schema::create('book_download_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down(): void
    {
        foreach (['bookmarks', 'book_download_histories', 'book_reading_histories', 'book_user_access', 'book_category_relations', 'books', 'book_categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
