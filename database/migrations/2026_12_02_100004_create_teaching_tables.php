<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date');
            $table->string('status', 20)->default('present'); // present, absent, late, sick
            $table->string('reason')->nullable();
            $table->string('proof_path')->nullable();
            $table->boolean('synced_from_offline')->default(false);
            $table->timestamps();
            $table->unique(['student_id', 'date']);
        });

        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('topic');
            $table->string('scale_type', 20)->default('5_point'); // 5_point, 100_point, letter, rubric
            $table->decimal('score_numeric', 6, 2); // normalized 0-100 for analytics
            $table->string('score_display', 20); // "5", "94", "A+", "4.8"
            $table->json('rubric_json')->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('graded_at');
            $table->timestamps();
        });

        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('media_type', 20)->default('text'); // text, image, audio, video
            $table->string('media_url')->nullable();
            $table->timestamp('deadline');
            $table->unsignedInteger('max_score')->default(100);
            $table->timestamps();
        });

        Schema::create('homework_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homework_id')->constrained('homeworks')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->text('content')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamp('submitted_at');
            $table->boolean('is_late')->default(false);
            $table->unsignedInteger('score')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
        });

        Schema::create('lesson_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('file_type', 20)->default('pdf'); // pptx, pdf, notes, video
            $table->string('file_url')->nullable();
            $table->text('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('behavior_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tag', 50); // #lider, #yordamchi, #intizom_buzildi
            $table->string('polarity', 20)->default('positive'); // positive, warning
            $table->integer('coins_delta')->default(10);
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->string('mode', 20)->default('offline'); // online, offline
            $table->string('meeting_link')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->string('status', 20)->default('available'); // available, booked, completed
            $table->string('topic')->nullable();
            $table->timestamps();
        });

        Schema::create('internal_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('channel', 30)->default('metodbirlashma'); // metodbirlashma, management, announcements
            $table->string('title')->nullable();
            $table->text('body');
            $table->boolean('is_urgent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_messages');
        Schema::dropIfExists('booking_slots');
        Schema::dropIfExists('behavior_tags');
        Schema::dropIfExists('lesson_materials');
        Schema::dropIfExists('homework_submissions');
        Schema::dropIfExists('homeworks');
        Schema::dropIfExists('grades');
        Schema::dropIfExists('attendances');
    }
};
