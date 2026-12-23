<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Tambah kolom ke tabel users ─────────────────────────────────────
        Schema::table('users', function (Blueprint $table) {
            // username bisa null untuk backward-compat
            $table->string('username')->nullable()->after('id');
            $table->enum('role', ['admin', 'teacher', 'student'])->default('student')->after('email');
            $table->boolean('is_online')->default(false)->after('role');
        });

        // ─── teacher_profiles ─────────────────────────────────────────────────
        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // ─── student_profiles ─────────────────────────────────────────────────
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // ─── classrooms ───────────────────────────────────────────────────────
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        // ─── class_teachers ───────────────────────────────────────────────────
        Schema::create('class_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_coordinator')->default(false);
            $table->timestamps();

            $table->unique(['classroom_id', 'teacher_id']);
        });

        // ─── class_members ────────────────────────────────────────────────────
        Schema::create('class_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->unique(['classroom_id', 'student_id']);
        });

        // ─── material_categories ──────────────────────────────────────────────
        Schema::create('material_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ─── materials ────────────────────────────────────────────────────────
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('material_categories')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // ─── material_media ───────────────────────────────────────────────────
        Schema::create('material_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->enum('media_type', ['youtube', 'ppt', 'dictionary', 'image', 'file']);
            $table->string('title')->nullable();
            $table->string('url')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

        // ─── material_progress ────────────────────────────────────────────────
        Schema::create('material_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['material_id', 'student_id']);
        });

        // ─── cefr_levels ──────────────────────────────────────────────────────
        Schema::create('cefr_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // A1, A2, B1, B2, C1, C2
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ─── question_banks ───────────────────────────────────────────────────
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ─── questions ────────────────────────────────────────────────────────
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_id')->constrained()->cascadeOnDelete();
            $table->enum('question_type', ['multiple_choice', 'short_answer']);
            $table->text('question_text');
            $table->decimal('points', 8, 2)->default(10.00);
            $table->timestamps();
        });

        // ─── question_options ─────────────────────────────────────────────────
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->text('option_text');
            $table->unsignedTinyInteger('option_order')->default(0);
            $table->boolean('is_correct')->default(false);
            // persentase nilai jika memilih opsi ini (0–100); null = hanya benar/salah
            $table->decimal('percentage_value', 5, 2)->nullable();
            $table->timestamps();
        });

        // ─── question_answers (kunci jawaban short_answer) ────────────────────
        Schema::create('question_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->text('answer_text');
            $table->timestamps();
        });

        // ─── assessments ──────────────────────────────────────────────────────
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('activity_type', ['exercise', 'quiz', 'assessment'])->default('exercise');
            $table->timestamp('deadline')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(30);
            $table->unsignedTinyInteger('max_attempts')->default(1); // 0 = tidak terbatas
            $table->boolean('measures_cefr')->default(false);
            $table->timestamps();
        });

        // ─── assessment_questions ─────────────────────────────────────────────
        Schema::create('assessment_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('question_order')->default(0);
            // bobot poin per soal dalam assessment ini (null = pakai question.points)
            $table->decimal('points_override', 8, 2)->nullable();
            $table->timestamps();

            $table->unique(['assessment_id', 'question_id']);
        });

        // ─── assessment_attempts ──────────────────────────────────────────────
        Schema::create('assessment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('attempt_number')->default(1);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('score', 8, 2)->nullable();
            $table->foreignId('cefr_level_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // ─── assessment_answers ───────────────────────────────────────────────
        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('selected_option_id')->nullable()->constrained('question_options')->nullOnDelete();
            $table->text('answer_text')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->decimal('points_earned', 8, 2)->default(0);
            $table->timestamps();
        });

        // ─── assignments (tugas upload berkas) ────────────────────────────────
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('deadline')->nullable();
            $table->decimal('max_points', 8, 2)->default(100);
            $table->string('allowed_file_types')->nullable(); // e.g. "PDF,DOCX,MP3"
            $table->unsignedTinyInteger('max_file_size_mb')->default(10);
            $table->timestamps();
        });

        // ─── assignment_submissions ────────────────────────────────────────────
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedInteger('file_size')->nullable(); // bytes
            $table->text('student_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('score', 8, 2)->nullable();
            $table->text('teacher_feedback')->nullable();
            $table->enum('status', ['submitted', 'graded', 'late'])->default('submitted');
            $table->timestamps();

            $table->unique(['assignment_id', 'student_id']); // 1 pengumpulan per murid
        });

        // ─── notifications ────────────────────────────────────────────────────
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // ─── progress_reports ─────────────────────────────────────────────────
        Schema::create('progress_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->date('period_start');
            $table->date('period_end');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // ─── vocabularies ─────────────────────────────────────────────────────
        Schema::create('vocabularies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->string('german_word');
            $table->string('translation');
            $table->text('example_sentence')->nullable();
            $table->text('example_translation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vocabularies');
        Schema::dropIfExists('progress_reports');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('assessment_answers');
        Schema::dropIfExists('assessment_attempts');
        Schema::dropIfExists('assessment_questions');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('question_answers');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('question_banks');
        Schema::dropIfExists('cefr_levels');
        Schema::dropIfExists('material_progress');
        Schema::dropIfExists('material_media');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('material_categories');
        Schema::dropIfExists('class_members');
        Schema::dropIfExists('class_teachers');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('teacher_profiles');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'is_online']);
        });
    }
};
