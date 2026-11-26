<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->longText('content')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('show_in_menu')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('seo_title', 160)->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->string('seo_keywords', 300)->nullable();
            $table->timestamps();
        });

        Schema::create('post_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('slug', 100)->unique();
            $table->string('color', 20)->default('emerald');
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('post_categories')->nullOnDelete();
            $table->string('type', 20)->default('berita')->index();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('excerpt', 400)->nullable();
            $table->longText('content')->nullable();
            $table->string('cover')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('views')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->string('seo_title', 160)->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->string('seo_keywords', 300)->nullable();
            $table->timestamps();
        });

        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('subtitle', 300)->nullable();
            $table->string('image')->nullable();
            $table->string('button_label', 40)->nullable();
            $table->string('button_url', 300)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('cover')->nullable();
            $table->date('event_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->cascadeOnDelete();
            $table->string('image');
            $table->string('caption', 200)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('icon', 40)->default('building-2');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 40)->default('Umum');
            $table->text('description')->nullable();
            $table->string('schedule', 120)->nullable();
            $table->string('coach', 120)->nullable();
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('level', 30)->default('kabupaten');
            $table->unsignedSmallInteger('year');
            $table->string('person', 150)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('category', 30)->default('kegiatan');
            $table->date('start_date')->index();
            $table->date('end_date')->nullable();
            $table->string('start_time', 5)->nullable();
            $table->string('end_time', 5)->nullable();
            $table->string('location', 150)->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('category', 60)->default('Umum');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('file');
            $table->string('file_ext', 10)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedInteger('downloads_count')->default(0);
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no', 30)->unique();
            $table->string('name', 120);
            $table->string('email', 150);
            $table->string('phone', 30)->nullable();
            $table->string('category', 40)->default('Layanan');
            $table->string('subject', 200);
            $table->text('message');
            $table->string('attachment')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->string('priority', 20)->default('normal');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('complaint_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message');
            $table->boolean('is_internal')->default(false);
            $table->timestamps();
        });

        Schema::create('seo_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path', 250)->unique();
            $table->string('to_url', 500);
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->unsignedInteger('hits')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('archive_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->string('color', 20)->default('sky');
            $table->timestamps();
        });

        Schema::create('archives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('archive_categories')->nullOnDelete();
            $table->string('kind', 20)->default('dokumen')->index();
            $table->string('number', 100)->nullable();
            $table->string('title', 250);
            $table->date('date')->nullable();
            $table->string('party', 150)->nullable();
            $table->text('description')->nullable();
            $table->string('file')->nullable();
            $table->string('file_ext', 10)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('tags', 250)->nullable();
            $table->boolean('is_confidential')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('book_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->timestamps();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 30)->nullable();
            $table->string('title', 250)->index();
            $table->string('author', 150)->nullable();
            $table->string('publisher', 120)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('book_categories')->nullOnDelete();
            $table->string('shelf', 40)->nullable();
            $table->unsignedSmallInteger('stock')->default(1);
            $table->unsignedSmallInteger('available')->default(1);
            $table->string('cover')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_no', 30)->unique();
            $table->foreignId('book_id')->constrained()->restrictOnDelete();
            $table->string('borrower_type', 10)->default('student');
            $table->foreignId('student_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $table->date('loan_date');
            $table->date('due_date');
            $table->date('returned_at')->nullable();
            $table->string('status', 20)->default('borrowed')->index();
            $table->decimal('fine', 12, 2)->default(0);
            $table->boolean('fine_paid')->default(false);
            $table->unsignedTinyInteger('renew_count')->default(0);
            $table->string('notes', 250)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('issued_documents', function (Blueprint $table) {
            $table->id();
            $table->string('number', 60)->unique();
            $table->string('type', 40)->index();
            $table->string('title', 200);
            $table->foreignId('student_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('applicant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $table->date('issued_at');
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['issued_documents', 'loans', 'books', 'book_categories', 'archives', 'archive_categories', 'seo_redirects', 'complaint_replies', 'complaints', 'downloads', 'events', 'achievements', 'extracurriculars', 'facilities', 'gallery_photos', 'galleries', 'sliders', 'posts', 'post_categories', 'pages'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
