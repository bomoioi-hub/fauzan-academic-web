<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value')->nullable();
            $table->string('type', 20)->default('text'); // text, textarea, image, color, boolean, url, email, json
            $table->string('group', 50)->default('general')->index();
            $table->string('label')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('front_title', 50)->nullable();   // Dr.
            $table->string('back_title', 100)->nullable();   // S.Kom., M.Cs.
            $table->string('position')->nullable();          // Dosen & Peneliti
            $table->string('institution')->nullable();
            $table->string('department')->nullable();
            $table->string('headline')->nullable();
            $table->text('short_bio')->nullable();
            $table->longText('biography')->nullable();
            $table->text('research_interests')->nullable(); // dipisah baris
            $table->string('photo_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->timestamps();
        });

        Schema::create('education_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->string('degree', 50);           // S1, S2, S3
            $table->string('major');
            $table->string('institution');
            $table->string('location')->nullable();
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->string('thesis_title', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('organization');
            $table->string('type', 30)->default('academic'); // academic, professional, organization
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category', 50)->default('expertise');
            $table->unsignedTinyInteger('level')->default(80);
            $table->string('icon', 50)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('academic_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('role')->nullable();
            $table->string('organizer')->nullable();
            $table->date('activity_date')->nullable();
            $table->text('description')->nullable();
            $table->string('url', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->enum('status', ['new', 'read', 'replied', 'archived'])->default('new')->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->string('authors', 500);
            $table->string('type', 30)->default('journal'); // journal, conference, book_chapter, book, other
            $table->string('venue')->nullable();           // nama jurnal/konferensi
            $table->string('publisher')->nullable();
            $table->string('indexing')->nullable();        // Scopus Q1, SINTA 2
            $table->unsignedSmallInteger('year')->index();
            $table->string('volume', 50)->nullable();
            $table->string('issue', 50)->nullable();
            $table->string('pages', 50)->nullable();
            $table->string('doi')->nullable();
            $table->string('url', 500)->nullable();
            $table->text('abstract')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('research_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->string('kind', 20)->default('research'); // research, project, community_service
            $table->string('role')->nullable();
            $table->string('funder')->nullable();
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->enum('status', ['planned', 'ongoing', 'completed'])->default('ongoing')->index();
            $table->text('description')->nullable();
            $table->string('url', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        foreach (['research_projects', 'publications', 'contact_messages', 'academic_activities', 'skills', 'experiences', 'education_histories', 'profiles', 'website_settings'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
