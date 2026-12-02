<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('module', 40); // test_generator, ktp_plan, omr_scan, handwriting_scan, smart_report, weak_spots
            $table->string('title');
            $table->json('input_json')->nullable();
            $table->json('output_json')->nullable();
            $table->foreignId('target_class_id')->nullable()->constrained('school_classes')->nullOnDelete();
            $table->foreignId('target_student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('turniket_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('direction', 10); // in, out
            $table->string('gate_name')->default('Asosiy kirish');
            $table->string('method', 20)->default('qr'); // qr, card, face_id
            $table->timestamp('logged_at');
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('requested_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 40)->unique();
            $table->string('purpose')->default('O\'qish joyidan ma\'lumotnoma');
            $table->timestamp('issued_at');
            $table->timestamps();
        });

        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('coach_name');
            $table->string('schedule_text');
            $table->string('room_name')->nullable();
            $table->unsignedInteger('capacity')->default(20);
            $table->unsignedBigInteger('monthly_fee')->default(0);
            $table->string('category', 30)->default('STEM');
            $table->timestamps();
        });

        Schema::create('club_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->timestamp('enrolled_at');
            $table->timestamps();
            $table->unique(['club_id', 'student_id']);
        });

        Schema::create('parent_surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('month', 20)->default('2026-12');
            $table->unsignedTinyInteger('facility_rating')->default(5);
            $table->unsignedTinyInteger('canteen_rating')->default(5);
            $table->unsignedTinyInteger('teacher_rating')->default(5);
            $table->text('comment')->nullable();
            $table->boolean('is_anonymous')->default(true);
            $table->timestamps();
        });

        Schema::create('telegram_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('student_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient_phone', 40)->nullable();
            $table->string('category', 30); // turniket, billing, smart_report, bus, spravka, grade
            $table->text('message');
            $table->json('action_links_json')->nullable();
            $table->string('status', 20)->default('sent');
            $table->timestamp('sent_at');
            $table->timestamps();
        });

        Schema::create('reward_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('category', 30)->default('merch'); // merch, food, coupon, book
            $table->unsignedInteger('coin_cost');
            $table->unsignedInteger('stock')->default(20);
            $table->string('icon', 40)->default('gift');
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->integer('amount');
            $table->string('type', 10); // earn, spend
            $table->string('source', 50); // grade, attendance, behavior, olympiad, store
            $table->string('description');
            $table->timestamps();
        });

        Schema::create('reward_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('coin_cost');
            $table->string('voucher_code', 30)->unique();
            $table->string('status', 20)->default('active'); // active, fulfilled
            $table->timestamps();
        });

        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('description');
            $table->string('icon', 40)->default('star');
            $table->string('color', 20)->default('#3B3FD9');
            $table->string('criteria_text')->nullable();
            $table->timestamps();
        });

        Schema::create('student_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->timestamp('awarded_at');
            $table->timestamps();
            $table->unique(['student_id', 'badge_id']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name');
            $table->string('user_role', 30)->default('system');
            $table->string('action', 60);
            $table->string('entity_type', 60);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values_json')->nullable();
            $table->json('new_values_json')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('demo_requests', function (Blueprint $table) {
            $table->id();
            $table->string('school_name');
            $table->string('contact_name');
            $table->string('phone', 40);
            $table->unsignedInteger('branches_count')->default(1);
            $table->unsignedInteger('students_count')->default(300);
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_requests');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('student_badges');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('reward_redemptions');
        Schema::dropIfExists('coin_transactions');
        Schema::dropIfExists('reward_items');
        Schema::dropIfExists('telegram_notifications');
        Schema::dropIfExists('parent_surveys');
        Schema::dropIfExists('club_enrollments');
        Schema::dropIfExists('clubs');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('turniket_logs');
        Schema::dropIfExists('ai_generations');
    }
};
