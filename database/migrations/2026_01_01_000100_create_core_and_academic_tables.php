<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
        });

        Schema::create('counters', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->unsignedBigInteger('value')->default(0);
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 30)->index();
            $table->string('subject_type', 60)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description', 255);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('body')->nullable();
            $table->string('url', 300)->nullable();
            $table->string('icon', 40)->default('bell');
            $table->string('tone', 20)->default('emerald');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'read_at']);
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20)->unique();
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(false);
            $table->string('notes', 300)->nullable();
            $table->timestamps();
        });

        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('color', 20)->default('emerald');
            $table->string('icon', 40)->default('book-open');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 30)->nullable()->unique();
            $table->string('nuptk', 30)->nullable();
            $table->string('name', 120);
            $table->string('gender', 1)->default('L');
            $table->string('birth_place', 80)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 20)->nullable();
            $table->string('position', 80)->default('Guru Mata Pelajaran');
            $table->string('subject', 100)->nullable();
            $table->string('employment_status', 30)->default('GTY');
            $table->string('education', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->date('join_date')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('show_on_site')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('name');
        });

        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 50);
            $table->unsignedTinyInteger('grade')->default(10);
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->unsignedSmallInteger('capacity')->default(36);
            $table->string('room', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['academic_year_id', 'name']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 30)->nullable()->unique();
            $table->string('nisn', 20)->nullable()->index();
            $table->string('name', 120)->index();
            $table->string('gender', 1)->default('L');
            $table->string('birth_place', 80)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('father_name', 120)->nullable();
            $table->string('mother_name', 120)->nullable();
            $table->string('guardian_name', 120)->nullable();
            $table->string('parent_phone', 30)->nullable();
            $table->string('parent_job', 80)->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('entry_year')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nis', 30)->nullable();
            $table->string('nisn', 20)->nullable();
            $table->string('name', 120)->index();
            $table->string('gender', 1)->default('L');
            $table->unsignedSmallInteger('graduation_year')->index();
            $table->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->string('activity_type', 20)->default('kuliah');
            $table->string('institution', 150)->nullable();
            $table->string('position', 150)->nullable();
            $table->text('testimonial')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['alumni', 'students', 'classrooms', 'teachers', 'majors', 'academic_years', 'app_notifications', 'activity_logs', 'counters', 'settings'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
