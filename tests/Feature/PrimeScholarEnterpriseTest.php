<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Invoice;
use App\Models\RewardItem;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\PrimeScholarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrimeScholarEnterpriseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PrimeScholarSeeder::class);
    }

    public function test_all_pages_render_for_their_authorized_roles_and_block_cross_role_access(): void
    {
        $this->get('/')->assertOk()->assertSee('Prime Scholar');
        $this->get('/mobile-designs')->assertOk()->assertSee('Mobil Ilova UI Dizayn Tizimi');
        $this->get('/login')->assertOk();

        // 1. Director accesses /admin/* and /ai, but is redirected away from /teacher/* and /portal
        $director = User::where('email', 'director@primescholar.uz')->firstOrFail();
        $this->actingAs($director);

        foreach (['/admin', '/admin/branches', '/admin/schedule', '/admin/billing', '/admin/hr', '/admin/logistics', '/admin/users', '/admin/audit-logs', '/ai', '/gamification'] as $url) {
            $this->get($url)->assertStatus(200, "Director failed rendering {$url}");
        }
        $this->get('/teacher/attendance')->assertRedirect(route('admin.dashboard'));
        $this->get('/portal')->assertRedirect(route('admin.dashboard'));

        // 2. Teacher accesses /teacher/* and /ai, but CANNOT enter /admin or /portal
        $teacher = User::where('email', 'teacher@primescholar.uz')->firstOrFail();
        $this->actingAs($teacher);

        foreach (['/teacher/attendance', '/teacher/gradebook', '/teacher/homework', '/teacher/communication', '/ai', '/gamification'] as $url) {
            $this->get($url)->assertStatus(200, "Teacher failed rendering {$url}");
        }
        $this->get('/admin')->assertRedirect(route('teacher.attendance'));
        $this->get('/admin/billing')->assertRedirect(route('teacher.attendance'));
        $this->get('/portal')->assertRedirect(route('teacher.attendance'));

        // 3. Parent & Student access /portal and /gamification, but CANNOT enter /admin or /teacher
        $parent = User::where('email', 'parent@primescholar.uz')->firstOrFail();
        $this->actingAs($parent);

        $this->get('/portal')->assertOk();
        $this->get('/gamification')->assertOk();
        $this->get('/admin')->assertRedirect(route('portal.index'));
        $this->get('/teacher/attendance')->assertRedirect(route('portal.index'));
        $this->get('/ai')->assertRedirect(route('portal.index'));
    }

    public function test_core_enterprise_workflows_and_audit_logging(): void
    {
        $director = User::where('email', 'director@primescholar.uz')->firstOrFail();
        $teacher = User::where('email', 'teacher@primescholar.uz')->firstOrFail();
        $parent = User::where('email', 'parent@primescholar.uz')->firstOrFail();
        $student = Student::firstOrFail();
        $subject = Subject::firstOrFail();
        $class = SchoolClass::firstOrFail();

        // Director workflows
        $this->actingAs($director);
        $this->post('/locale', ['locale' => 'ru'])->assertRedirect();
        $this->post('/locale', ['locale' => 'uz'])->assertRedirect();
        $this->post('/admin/schedule/auto')->assertRedirect()->assertSessionHas('success');

        $inv = Invoice::whereIn('status', ['overdue', 'pending'])->firstOrFail();
        $this->post("/admin/billing/{$inv->id}/reminder")->assertRedirect()->assertSessionHas('success');
        $this->post('/admin/hr/recalculate-kpi')->assertRedirect()->assertSessionHas('success');

        // Teacher workflows
        $this->actingAs($teacher);
        $coinsBefore = $student->scholar_coins;
        $this->post('/teacher/gradebook', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'topic' => 'Test Mavzu',
            'scale_type' => '100_point',
            'score_input' => '96',
            'comment' => 'A\'lo!',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertGreaterThan($coinsBefore, $student->fresh()->scholar_coins);

        $this->postJson('/offline-sync', [
            'items' => [
                ['type' => 'attendance', 'student_id' => $student->id, 'date' => today()->format('Y-m-d'), 'status' => 'present'],
            ],
        ])->assertOk()->assertJson(['status' => 'ok', 'synced' => 1]);

        $this->post('/ai/test', [
            'subject_id' => $subject->id, 'school_class_id' => $class->id,
            'topic' => 'Algoritmlar', 'difficulty' => 'medium', 'questions_count' => 6,
        ])->assertRedirect()->assertSessionHas('success');

        $this->post('/ai/omr', [
            'student_id' => $student->id, 'subject_id' => $subject->id,
            'topic' => 'OMR Test', 'answer_key' => 'ABCDAB', 'student_answers' => 'ABCDAB', 'save_to_gradebook' => 1,
        ])->assertRedirect()->assertSessionHas('success');

        $this->post('/ai/smart-report', [
            'student_id' => $student->id, 'send_telegram' => 1,
        ])->assertRedirect()->assertSessionHas('success');

        // Parent workflows: QR Certificate & Reward Store
        $this->actingAs($parent);
        $this->post("/portal/certificate/{$student->id}", ['purpose' => 'Elchixona uchun'])->assertRedirect();
        $cert = Certificate::latest('id')->firstOrFail();
        $this->get("/verify/certificate/{$cert->code}")->assertOk()->assertSee($cert->code);

        $item = RewardItem::where('coin_cost', '<=', $student->fresh()->scholar_coins)->firstOrFail();
        $this->post("/gamification/redeem/{$item->id}", ['student_id' => $student->id])
            ->assertRedirect()->assertSessionHas('success');
    }

    public function test_strict_role_login_isolation(): void
    {
        // Registering as teacher redirects ONLY to teacher panel
        $this->post('/register', [
            'name' => 'Yangi Ustoz',
            'email' => 'yangi.ustoz@primescholar.uz',
            'phone' => '+998 90 111 22 33',
            'role' => 'teacher',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('teacher.attendance'));

        $this->post('/logout');

        // Trying to log into Director portal with a Teacher email MUST fail!
        $this->post('/login', [
            'email' => 'yangi.ustoz@primescholar.uz',
            'password' => 'Password123!',
            'login_role' => 'director',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Logging into Teacher portal with that Teacher email MUST succeed!
        $this->post('/login', [
            'email' => 'yangi.ustoz@primescholar.uz',
            'password' => 'Password123!',
            'login_role' => 'teacher',
        ])->assertRedirect(route('teacher.attendance'));
        $this->assertAuthenticated();
    }

    public function test_registration_works_on_fresh_empty_server_database_behind_https_proxy(): void
    {
        // Wipe seeded branches & students to simulate fresh unseeded Wasmer DB
        \App\Models\Branch::query()->delete();

        $this->withServerVariables(['HTTP_X_FORWARDED_PROTO' => 'https'])
            ->get('/register')->assertOk();

        // Register a director on empty DB
        $this->post('/register', [
            'name' => 'Server Direktor',
            'email' => 'server.dir@primescholar.uz',
            'role' => 'director',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')->assertOk();
        $this->post('/logout');

        // Register a parent on DB with 0 students -> must render portal.empty (HTTP 200, no 404 or redirect loop)
        $this->post('/register', [
            'name' => 'Server Ota-ona',
            'email' => 'server.parent@primescholar.uz',
            'role' => 'parent',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('portal.index'));
        $this->get('/portal')->assertOk()->assertSee('Hisobingiz muvaffaqiyatli yaratildi');
        $this->post('/logout');

        // Register a student on empty DB -> auto-creates student profile and renders /portal (HTTP 200)
        $this->post('/register', [
            'name' => 'Server Oquvchi',
            'email' => 'server.student@primescholar.uz',
            'role' => 'student',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('portal.index'));
        $this->get('/portal')->assertOk()->assertSee('Server Oquvchi');
    }
}
