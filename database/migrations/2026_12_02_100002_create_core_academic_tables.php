<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->string('city')->default('Toshkent');
            $table->string('address');
            $table->string('phone', 40)->nullable();
            $table->string('director_name')->nullable();
            $table->unsignedInteger('capacity')->default(500);
            $table->unsignedBigInteger('monthly_fee_default')->default(2500000);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        Schema::create('quarters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('number');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('building')->default('A blok');
            $table->unsignedInteger('capacity')->default(28);
            $table->string('type', 30)->default('regular'); // regular, lab, smart, gym, canteen
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->string('color', 20)->default('#3B3FD9');
            $table->string('category', 40)->default('STEM');
            $table->timestamps();
        });

        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name'); // 7-A, 9-B, IELTS Pro
            $table->unsignedTinyInteger('grade_level')->default(7);
            $table->string('type', 40)->default('regular'); // regular, intensive_math, intensive_english, stem
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->unsignedInteger('max_students')->default(26);
            $table->timestamps();
        });

        Schema::create('bus_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('plate_number', 30);
            $table->string('driver_name');
            $table->string('driver_phone', 40);
            $table->json('stops_json')->nullable();
            $table->string('departure_time', 20)->default('07:30');
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->nullable()->constrained('school_classes')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('bus_route_id')->nullable()->constrained('bus_routes')->nullOnDelete();
            $table->string('full_name');
            $table->string('student_code', 30)->unique();
            $table->date('birth_date')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone', 40)->nullable();
            $table->unsignedBigInteger('monthly_tuition')->default(2500000);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->string('discount_reason')->nullable();
            $table->unsignedInteger('scholar_coins')->default(0);
            $table->string('turniket_status', 10)->default('in'); // in, out
            $table->timestamp('last_turniket_at')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('bus_routes');
        Schema::dropIfExists('school_classes');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('quarters');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('branches');
    }
};
