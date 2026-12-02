<?php

use App\Http\Controllers\Admin\AcademicController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\HrLogisticsController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AiStudioController;
use App\Http\Controllers\GamificationController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Public Landing, Demo Request, Mobile App UI Kit & QR Verification
Route::get('/', [PublicController::class, 'landing'])->name('landing');
Route::post('/demo-request', [PublicController::class, 'storeDemoRequest'])->name('demo.request');
Route::get('/mobile-designs', [PublicController::class, 'mobileDesigns'])->name('mobile.designs');
Route::get('/verify/certificate/{code}', [PublicController::class, 'verifyCertificate'])->name('verify.certificate');

// Global Switchers (Locale & Branch)
Route::post('/locale', [PublicController::class, 'switchLocale'])->name('locale.switch');
Route::post('/branch', [PublicController::class, 'switchBranch'])->middleware('auth')->name('branch.switch');

// Redirect /dashboard strictly to authenticated user's own role home
Route::get('/dashboard', function () {
    $role = auth()->user()?->role;
    return match ($role) {
        'director', 'admin' => redirect()->route('admin.dashboard'),
        'teacher' => redirect()->route('teacher.attendance'),
        default => redirect()->route('portal.index'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    // Offline Sync API (teachers & admins)
    Route::post('/offline-sync', [PublicController::class, 'offlineSync'])
        ->middleware('role:teacher,director,admin')
        ->name('offline.sync');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. DIRECTOR & ADMIN ENTERPRISE PANEL — STRICTLY director & admin ONLY!
    Route::prefix('admin')->name('admin.')->middleware('role:director,admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/audit-logs', [AdminDashboardController::class, 'auditLogs'])->name('audit');

        Route::get('/users', [UserManagementController::class, 'index'])->name('users');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::post('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.update-role');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

        Route::get('/branches', [AcademicController::class, 'index'])->name('branches');
        Route::post('/branches', [AcademicController::class, 'storeBranch'])->name('branches.store');
        Route::post('/branches/{branch}/toggle', [AcademicController::class, 'toggleBranch'])->name('branches.toggle');
        Route::post('/quarters/{quarter}/activate', [AcademicController::class, 'activateQuarter'])->name('quarters.activate');
        Route::post('/rooms', [AcademicController::class, 'storeRoom'])->name('rooms.store');
        Route::post('/classes', [AcademicController::class, 'storeClass'])->name('classes.store');
        Route::post('/students', [AcademicController::class, 'storeStudent'])->name('students.store');

        Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
        Route::post('/schedule/auto', [ScheduleController::class, 'autoGenerate'])->name('schedule.auto');
        Route::post('/schedule/slots', [ScheduleController::class, 'storeSlot'])->name('schedule.store');
        Route::delete('/schedule/slots/{slot}', [ScheduleController::class, 'deleteSlot'])->name('schedule.delete');
        Route::post('/substitutions', [ScheduleController::class, 'createSubstitution'])->name('substitutions.store');
        Route::post('/substitutions/{substitution}/assign', [ScheduleController::class, 'assignSubstitution'])->name('substitutions.assign');

        Route::get('/billing', [BillingController::class, 'index'])->name('billing');
        Route::post('/billing/{invoice}/pay', [BillingController::class, 'recordPayment'])->name('billing.pay');
        Route::post('/billing/{invoice}/reminder', [BillingController::class, 'sendReminder'])->name('billing.reminder');
        Route::post('/billing/bulk-reminders', [BillingController::class, 'sendBulkReminders'])->name('billing.bulk-reminders');
        Route::post('/billing/grants', [BillingController::class, 'storeDiscount'])->name('billing.grant.store');
        Route::post('/billing/grants/apply', [BillingController::class, 'applyDiscountToStudent'])->name('billing.grant.apply');

        Route::get('/hr', [HrLogisticsController::class, 'hr'])->name('hr');
        Route::post('/hr/checkin', [HrLogisticsController::class, 'checkin'])->name('hr.checkin');
        Route::post('/hr/recalculate-kpi', [HrLogisticsController::class, 'recalculateKpi'])->name('hr.recalculate');

        Route::get('/logistics', [HrLogisticsController::class, 'logistics'])->name('logistics');
        Route::post('/logistics/bus', [HrLogisticsController::class, 'logBusEvent'])->name('logistics.bus');
        Route::post('/logistics/canteen', [HrLogisticsController::class, 'logCanteenMeal'])->name('logistics.canteen');
        Route::post('/logistics/menu/{menu}', [HrLogisticsController::class, 'updateMenu'])->name('logistics.menu');
    });

    // 2. TEACHER WORKSPACE — STRICTLY teacher ONLY!
    Route::prefix('teacher')->name('teacher.')->middleware('role:teacher')->group(function () {
        Route::get('/attendance', [TeacherController::class, 'attendance'])->name('attendance');
        Route::post('/attendance', [TeacherController::class, 'saveAttendance'])->name('attendance.save');

        Route::get('/gradebook', [TeacherController::class, 'gradebook'])->name('gradebook');
        Route::post('/gradebook', [TeacherController::class, 'storeGrade'])->name('gradebook.store');
        Route::delete('/gradebook/{grade}', [TeacherController::class, 'deleteGrade'])->name('gradebook.delete');

        Route::get('/homework', [TeacherController::class, 'homework'])->name('homework');
        Route::post('/homework', [TeacherController::class, 'storeHomework'])->name('homework.store');
        Route::post('/homework/submissions/{submission}/grade', [TeacherController::class, 'gradeSubmission'])->name('homework.grade');
        Route::post('/materials', [TeacherController::class, 'storeMaterial'])->name('materials.store');

        Route::get('/communication', [TeacherController::class, 'communication'])->name('communication');
        Route::post('/behavior', [TeacherController::class, 'storeBehaviorTag'])->name('behavior.store');
        Route::post('/booking', [TeacherController::class, 'storeBookingSlot'])->name('booking.store');
        Route::post('/chat', [TeacherController::class, 'storeMessage'])->name('chat.store');
    });

    // 3. AI STUDIO — teachers, directors & admins ONLY!
    Route::prefix('ai')->name('ai.')->middleware('role:teacher,director,admin')->group(function () {
        Route::get('/', [AiStudioController::class, 'index'])->name('studio');
        Route::post('/test', [AiStudioController::class, 'generateTest'])->name('test');
        Route::post('/ktp', [AiStudioController::class, 'generateKtp'])->name('ktp');
        Route::get('/ktp/{generation}/word', [AiStudioController::class, 'downloadKtpWord'])->name('ktp.word');
        Route::post('/omr', [AiStudioController::class, 'scanOmr'])->name('omr');
        Route::post('/handwriting', [AiStudioController::class, 'scanHandwriting'])->name('handwriting');
        Route::post('/smart-report', [AiStudioController::class, 'generateSmartReport'])->name('smart-report');
    });

    // 4. PARENT & STUDENT PORTAL — STRICTLY parent & student ONLY!
    Route::prefix('portal')->name('portal.')->middleware('role:parent,student')->group(function () {
        Route::get('/', [PortalController::class, 'index'])->name('index');
        Route::post('/turniket/{student}', [PortalController::class, 'simulateTurniket'])->name('turniket');
        Route::post('/certificate/{student}', [PortalController::class, 'issueCertificate'])->name('certificate.issue');
        Route::get('/certificate/{certificate}/print', [PortalController::class, 'printCertificate'])->name('certificate.print');
        Route::post('/clubs/{club}/enroll', [PortalController::class, 'enrollClub'])->name('clubs.enroll');
        Route::post('/survey', [PortalController::class, 'submitSurvey'])->name('survey.submit');
        Route::post('/booking/{slot}', [PortalController::class, 'bookSlot'])->name('booking.book');
        Route::post('/homework/{homework}/submit', [PortalController::class, 'submitHomework'])->name('homework.submit');
    });

    // 5. GAMIFICATION — students & parents view/redeem; teachers & admins award coins/badges
    Route::prefix('gamification')->name('gamification.')->group(function () {
        Route::get('/', [GamificationController::class, 'index'])->name('index');
        Route::post('/redeem/{item}', [GamificationController::class, 'redeem'])->middleware('role:student,parent,director,admin')->name('redeem');
        Route::post('/award-coins', [GamificationController::class, 'awardCoins'])->middleware('role:teacher,director,admin')->name('award-coins');
        Route::post('/award-badge', [GamificationController::class, 'awardBadge'])->middleware('role:teacher,director,admin')->name('award-badge');
    });
});

require __DIR__.'/auth.php';
