<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->date('start_date');
            $table->date('end_date');
            $table->date('announcement_date')->nullable();
            $table->date('reregistration_start')->nullable();
            $table->date('reregistration_end')->nullable();
            $table->decimal('registration_fee', 14, 2)->default(0);
            $table->decimal('reregistration_fee', 14, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_announced')->default(false);
            $table->timestamp('announced_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ppdb_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 80);
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ppdb_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('major_id')->constrained()->cascadeOnDelete();
            $table->foreignId('track_id')->constrained('ppdb_tracks')->cascadeOnDelete();
            $table->unsignedSmallInteger('quota')->default(0);
            $table->timestamps();
            $table->unique(['academic_year_id', 'major_id', 'track_id']);
        });

        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('description', 255)->nullable();
            $table->boolean('is_required')->default(true);
            $table->foreignId('track_id')->nullable()->constrained('ppdb_tracks')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('ppdb_batches')->nullOnDelete();
            $table->string('registration_no', 30)->nullable()->unique();
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('track_id')->nullable()->constrained('ppdb_tracks')->nullOnDelete();
            $table->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('major2_id')->nullable()->constrained('majors')->nullOnDelete();

            $table->string('full_name', 120);
            $table->string('nisn', 20)->nullable();
            $table->string('nik', 20)->nullable();
            $table->string('gender', 1)->nullable();
            $table->string('birth_place', 80)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('village', 80)->nullable();
            $table->string('district', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->decimal('distance_km', 6, 2)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();

            $table->string('school_origin', 150)->nullable();
            $table->string('school_npsn', 20)->nullable();
            $table->unsignedSmallInteger('school_grad_year')->nullable();
            $table->decimal('avg_score', 5, 2)->nullable();
            $table->string('achievement_title', 150)->nullable();
            $table->string('achievement_level', 20)->default('none');

            $table->string('father_name', 120)->nullable();
            $table->string('father_job', 80)->nullable();
            $table->string('mother_name', 120)->nullable();
            $table->string('mother_job', 80)->nullable();
            $table->string('guardian_name', 120)->nullable();
            $table->string('parent_phone', 30)->nullable();
            $table->string('parent_income', 30)->nullable();
            $table->string('photo')->nullable();

            $table->decimal('test_score', 5, 2)->nullable();
            $table->decimal('final_score', 6, 2)->nullable();
            $table->unsignedSmallInteger('rank')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->text('decision_note')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamp('enrolled_at')->nullable();
            $table->foreignId('student_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index('full_name');
        });

        Schema::create('applicant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained()->cascadeOnDelete();
            $table->string('file');
            $table->string('original_name', 200)->nullable();
            $table->string('status', 20)->default('pending');
            $table->string('note', 255)->nullable();
            $table->timestamps();
            $table->unique(['applicant_id', 'document_type_id']);
        });

        Schema::create('applicant_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->nullable();
            $table->string('title', 150);
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('committees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('sk_number', 80)->nullable();
            $table->date('sk_date')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('committee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 120);
            $table->string('position', 60);
            $table->string('phone', 30)->nullable();
            $table->string('duties', 300)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name', 60);
            $table->string('account_number', 40);
            $table->string('account_holder', 120);
            $table->string('branch', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payment_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->string('kind', 20)->default('other')->index();
            $table->decimal('amount', 14, 2)->default(0);
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 30)->unique();
            $table->foreignId('payment_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('applicant_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('description', 255)->nullable();
            $table->decimal('amount', 14, 2);
            $table->string('method', 20)->nullable();
            $table->foreignId('bank_account_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_name', 120)->nullable();
            $table->string('proof')->nullable();
            $table->string('status', 20)->default('unpaid')->index();
            $table->date('due_date')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('receipt_no', 30)->nullable()->unique();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('note', 300)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['payments', 'payment_types', 'bank_accounts', 'committee_members', 'committees', 'applicant_histories', 'applicant_documents', 'applicants', 'document_types', 'ppdb_quotas', 'ppdb_tracks', 'ppdb_batches'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
