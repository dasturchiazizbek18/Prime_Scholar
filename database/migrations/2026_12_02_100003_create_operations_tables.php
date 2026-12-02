<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1=Mon .. 6=Sat
            $table->unsignedTinyInteger('period_number'); // 1..7
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->timestamps();
        });

        Schema::create('substitutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_slot_id')->constrained('schedule_slots')->cascadeOnDelete();
            $table->date('date');
            $table->foreignId('absent_teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('substitute_teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('open'); // open, assigned, completed
            $table->unsignedBigInteger('extra_pay')->default(120000);
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('discounts_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('percent');
            $table->string('type', 30)->default('olympiad'); // olympiad, sibling, grant, staff
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('billing_month', 20); // e.g. 2026-12
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->unsignedBigInteger('net_amount');
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->string('status', 20)->default('pending'); // paid, partial, overdue, pending
            $table->date('due_date');
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_method', 30)->nullable(); // payme, click, uzum, cash, transfer
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('hr_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->string('method', 20)->default('face_id'); // face_id, qr_code, manual
            $table->string('status', 20)->default('on_time'); // on_time, late, absent
            $table->unsignedTinyInteger('punctuality_score')->default(100);
            $table->timestamps();
        });

        Schema::create('bus_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bus_route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('action', 20); // boarded, alighted
            $table->string('stop_name');
            $table->timestamp('logged_at');
            $table->timestamps();
        });

        Schema::create('canteen_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1..6
            $table->string('breakfast');
            $table->string('lunch');
            $table->string('snack');
            $table->unsignedInteger('calories')->default(1450);
            $table->timestamps();
        });

        Schema::create('canteen_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('meal_type', 20); // breakfast, lunch, snack
            $table->timestamp('served_at');
            $table->string('status', 20)->default('served');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canteen_logs');
        Schema::dropIfExists('canteen_menus');
        Schema::dropIfExists('bus_logs');
        Schema::dropIfExists('hr_checkins');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('discounts_grants');
        Schema::dropIfExists('substitutions');
        Schema::dropIfExists('schedule_slots');
    }
};
