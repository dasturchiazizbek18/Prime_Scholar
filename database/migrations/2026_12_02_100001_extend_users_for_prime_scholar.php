<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('student')->after('email');
            $table->unsignedBigInteger('branch_id')->nullable()->after('role');
            $table->string('phone', 40)->nullable()->after('branch_id');
            $table->string('telegram_chat_id', 60)->nullable()->after('phone');
            $table->string('subject_specialty', 100)->nullable()->after('telegram_chat_id');
            $table->unsignedBigInteger('base_salary')->default(0)->after('subject_specialty');
            $table->decimal('kpi_score', 5, 2)->default(0)->after('base_salary');
            $table->unsignedBigInteger('bonus_amount')->default(0)->after('kpi_score');
            $table->string('qr_token', 64)->nullable()->after('bonus_amount');
            $table->string('avatar_color', 20)->default('#3B3FD9')->after('qr_token');
            $table->string('locale', 10)->default('uz')->after('avatar_color');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'branch_id', 'phone', 'telegram_chat_id', 'subject_specialty',
                'base_salary', 'kpi_score', 'bonus_amount', 'qr_token', 'avatar_color', 'locale',
            ]);
        });
    }
};
