<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Invoice;
use App\Models\RewardItem;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Substitution;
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

    public function test_all_public_and_authenticated_pages_render_without_error(): void
    {
        $this->get('/')->assertOk()->assertSee('Prime Scholar');
        $this->get('/mobile-designs')->assertOk()->assertSee('Mobil Ilova UI Dizayn Tizimi');
        $this->get('/login')->assertOk();

        $director = User::where('email', 'director@primescholar.uz')->firstOrFail();
        $this->actingAs($director);

        $pages = [
            '/admin',
            '/admin/branches',
            '/admin/schedule',
            '/admin/billing',
            '/admin/hr',
            '/admin/logistics',
            '/admin/users',
            '/admin/audit-logs',
            '/teacher/attendance',
            '/teacher/gradebook',
            '/teacher/homework',
            '/teacher/communication',
            '/ai',
            '/portal',
            '/gamification',
        ];

        foreach ($pages as $url) {
            $response = $this->get($url);
            $response->assertStatus(200, "Failed rendering {$url}");
        }
    }

    public function test_core_enterprise_workflows_and_audit_logging(): void
    {
        $director = User::where('email', 'director@primescholar.uz')->firstOrFail();
        $student = Student::firstOrFail();
        $subject = Subject::firstOrFail();
        $class = SchoolClass::firstOrFail();

        $this->actingAs($director);

        // 1. Multi-language switch
        $this->post('/locale', ['locale' => 'ru'])->assertRedirect();
        $this->post('/locale', ['locale' => 'uz_cyrl'])->assertRedirect();
        $this->post('/locale', ['locale' => 'uz'])->assertRedirect();

        // 2. Auto-Scheduler
        $this->post('/admin/schedule/auto')->assertRedirect()->assertSessionHas('success');

        // 3. Billing reminder & Telegram notification
        $inv = Invoice::whereIn('status', ['overdue', 'pending'])->firstOrFail();
        $this->post("/admin/billing/{$inv->id}/reminder")->assertRedirect()->assertSessionHas('success');

        // 4. HR KPI Recalculation
        $this->post('/admin/hr/recalculate-kpi')->assertRedirect()->assertSessionHas('success');

        // 5. Teacher Gradebook + ScholarCoins auto-award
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

        // 6. Offline Sync API
        $this->postJson('/offline-sync', [
            'items' => [
                ['type' => 'attendance', 'student_id' => $student->id, 'date' => today()->format('Y-m-d'), 'status' => 'present'],
            ],
        ])->assertOk()->assertJson(['status' => 'ok', 'synced' => 1]);

        // 7. AI Test, KTP, OMR, Smart Report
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

        // 8. Parent Portal QR Certificate Issue & Public Verification
        $certRes = $this->post("/portal/certificate/{$student->id}", ['purpose' => 'Elchixona uchun']);
        $certRes->assertRedirect();
        $cert = Certificate::latest('id')->firstOrFail();
        $this->get("/verify/certificate/{$cert->code}")->assertOk()->assertSee($cert->code);

        // 9. Gamification Reward Store Redemption
        $item = RewardItem::where('coin_cost', '<=', $student->fresh()->scholar_coins)->firstOrFail();
        $this->post("/gamification/redeem/{$item->id}", ['student_id' => $student->id])
            ->assertRedirect()->assertSessionHas('success');
    }

    public function test_registration_connects_directly_to_admin_panel(): void
    {
        $this->get('/register')->assertOk()->assertSee('Prime Scholar');

        $res = $this->post('/register', [
            'name' => 'Yangi Direktor',
            'email' => 'yangi.direktor@primescholar.uz',
            'phone' => '+998 90 999 11 22',
            'role' => 'director',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $res->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/users')->assertOk()->assertSee('Yangi Direktor')->assertSee('yangi.direktor@primescholar.uz');

        // Logout and login as director -> must go straight to /admin (not /portal)
        $this->post('/logout');
        $this->post('/login', [
            'email' => 'director@primescholar.uz',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'admin@primescholar.uz',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }
}
