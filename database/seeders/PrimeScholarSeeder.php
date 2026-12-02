<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\AiGeneration;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Badge;
use App\Models\BehaviorTag;
use App\Models\BookingSlot;
use App\Models\Branch;
use App\Models\BusLog;
use App\Models\BusRoute;
use App\Models\CanteenLog;
use App\Models\CanteenMenu;
use App\Models\Certificate;
use App\Models\Club;
use App\Models\CoinTransaction;
use App\Models\DemoRequest;
use App\Models\DiscountGrant;
use App\Models\Grade;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\HrCheckin;
use App\Models\InternalMessage;
use App\Models\Invoice;
use App\Models\LessonMaterial;
use App\Models\ParentSurvey;
use App\Models\Quarter;
use App\Models\RewardItem;
use App\Models\RewardRedemption;
use App\Models\Room;
use App\Models\ScheduleSlot;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Substitution;
use App\Models\TelegramNotification;
use App\Models\TurniketLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PrimeScholarSeeder extends Seeder
{
    public function run(): void
    {
        if (Branch::count() > 0) {
            return;
        }

        // 1. Branches
        $b1 = Branch::create([
            'name' => 'Chilonzor filiali',
            'code' => 'CHL-01',
            'city' => 'Toshkent',
            'address' => 'Chilonzor tumani, Bunyodkor ko\'chasi 14-uy',
            'phone' => '+998 71 200 11 01',
            'director_name' => 'Azizbek Rahimov',
            'capacity' => 520,
            'monthly_fee_default' => 2800000,
        ]);
        $b2 = Branch::create([
            'name' => 'Yunusobod filiali',
            'code' => 'YUN-02',
            'city' => 'Toshkent',
            'address' => 'Yunusobod tumani, Amir Temur shoh ko\'chasi 88',
            'phone' => '+998 71 200 11 02',
            'director_name' => 'Dilshod Toshmatov',
            'capacity' => 450,
            'monthly_fee_default' => 2600000,
        ]);
        $b3 = Branch::create([
            'name' => 'Mirzo Ulug\'bek filiali',
            'code' => 'MUL-03',
            'city' => 'Toshkent',
            'address' => 'Mirzo Ulug\'bek tumani, Buyuk Ipak Yo\'li 42',
            'phone' => '+998 71 200 11 03',
            'director_name' => 'Sevara Abdullayeva',
            'capacity' => 400,
            'monthly_fee_default' => 2500000,
        ]);

        // 2. Academic Year & Quarters
        $year = AcademicYear::create([
            'name' => '2026–2027 o\'quv yili',
            'start_date' => '2026-09-02',
            'end_date' => '2027-05-25',
            'is_current' => true,
        ]);

        $quarters = [
            ['1-chorak', 1, '2026-09-02', '2026-11-04', false],
            ['2-chorak', 2, '2026-11-11', '2026-12-28', true],
            ['3-chorak', 3, '2027-01-11', '2027-03-20', false],
            ['4-chorak', 4, '2027-03-29', '2027-05-25', false],
        ];
        foreach ($quarters as [$qName, $qNum, $qStart, $qEnd, $qCur]) {
            Quarter::create([
                'academic_year_id' => $year->id,
                'name' => $qName,
                'number' => $qNum,
                'start_date' => $qStart,
                'end_date' => $qEnd,
                'is_current' => $qCur,
            ]);
        }

        // 3. Rooms
        $roomsData = [
            [$b1->id, '101-xona (Smart)', 'A blok', 28, 'smart'],
            [$b1->id, '102-xona (STEM Lab)', 'A blok', 24, 'lab'],
            [$b1->id, '201-xona (Matematika)', 'B blok', 30, 'regular'],
            [$b1->id, '204-xona (IT & Robotika)', 'B blok', 26, 'lab'],
            [$b2->id, '105-xona (Smart)', 'Asosiy bino', 28, 'smart'],
            [$b2->id, '202-xona (Ingliz tili)', 'Asosiy bino', 22, 'regular'],
            [$b2->id, '208-xona (Fizika Lab)', 'Asosiy bino', 24, 'lab'],
            [$b3->id, '301-xona (Smart)', 'Yangi korpus', 26, 'smart'],
            [$b3->id, '302-xona (Olimpiada)', 'Yangi korpus', 20, 'regular'],
        ];
        $rooms = [];
        foreach ($roomsData as $r) {
            $rooms[] = Room::create([
                'branch_id' => $r[0], 'name' => $r[1], 'building' => $r[2],
                'capacity' => $r[3], 'type' => $r[4], 'is_available' => true,
            ]);
        }

        // 4. Subjects
        $subjectsData = [
            ['Matematika', 'MATH', '#3B3FD9', 'STEM'],
            ['Ingliz tili (IELTS)', 'ENG', '#0B6B45', 'Languages'],
            ['Fizika', 'PHYS', '#7C3AED', 'STEM'],
            ['Informatika va AI', 'CS', '#0284C7', 'STEM'],
            ['Ona tili va adabiyot', 'UZB', '#B45309', 'Humanities'],
            ['Jahon tarixi', 'HIST', '#BE123C', 'Humanities'],
            ['Kimyo', 'CHEM', '#0F766E', 'Science'],
            ['Biologiya', 'BIO', '#15803D', 'Science'],
        ];
        $subjects = [];
        foreach ($subjectsData as $s) {
            $subjects[$s[1]] = Subject::create([
                'name' => $s[0], 'code' => $s[1], 'color' => $s[2], 'category' => $s[3],
            ]);
        }

        // 5. Users (Director, Admin, Teachers, Parents, Student)
        $pw = Hash::make('password');

        $director = User::create([
            'name' => 'Azizbek Rahimov',
            'email' => 'director@primescholar.uz',
            'password' => $pw,
            'role' => 'director',
            'branch_id' => $b1->id,
            'phone' => '+998 90 100 00 01',
            'base_salary' => 22000000,
            'kpi_score' => 98.5,
            'bonus_amount' => 4200000,
            'qr_token' => 'PS-DIR-001',
            'avatar_color' => '#3B3FD9',
        ]);

        User::create([
            'name' => 'Dilshod Toshmatov',
            'email' => 'admin@primescholar.uz',
            'password' => $pw,
            'role' => 'admin',
            'branch_id' => $b2->id,
            'phone' => '+998 90 100 00 02',
            'base_salary' => 14500000,
            'kpi_score' => 94.0,
            'bonus_amount' => 2100000,
            'qr_token' => 'PS-ADM-002',
            'avatar_color' => '#2B2FB5',
        ]);

        $teachersSpec = [
            ['Malika Karimova', 'teacher@primescholar.uz', $b1->id, 'Matematika', 11500000, 96.4, 2400000, '#3B3FD9'],
            ['Sardorbek Alimov', 'sardor.alimov@primescholar.uz', $b1->id, 'Ingliz tili (IELTS)', 12000000, 94.8, 2150000, '#0B6B45'],
            ['Jasur Rustamov', 'jasur.rustamov@primescholar.uz', $b1->id, 'Informatika va AI', 12500000, 97.2, 2600000, '#0284C7'],
            ['Gulnora Saidova', 'gulnora.saidova@primescholar.uz', $b2->id, 'Fizika', 10800000, 91.5, 1650000, '#7C3AED'],
            ['Bobur Mirzayev', 'bobur.mirzayev@primescholar.uz', $b2->id, 'Ona tili va adabiyot', 9800000, 93.0, 1750000, '#B45309'],
            ['Nilufar Qodirova', 'nilufar.qodirova@primescholar.uz', $b3->id, 'Kimyo', 10200000, 95.1, 1950000, '#0F766E'],
        ];
        $teachers = [];
        foreach ($teachersSpec as $i => $t) {
            $teachers[] = User::create([
                'name' => $t[0], 'email' => $t[1], 'password' => $pw, 'role' => 'teacher',
                'branch_id' => $t[2], 'phone' => '+998 90 210 00 0' . ($i + 1),
                'subject_specialty' => $t[3], 'base_salary' => $t[4],
                'kpi_score' => $t[5], 'bonus_amount' => $t[6],
                'qr_token' => 'PS-TCH-00' . ($i + 1), 'avatar_color' => $t[7],
            ]);
        }

        $parent1 = User::create([
            'name' => 'Karimov Rustam (Ota-ona)',
            'email' => 'parent@primescholar.uz',
            'password' => $pw,
            'role' => 'parent',
            'branch_id' => $b1->id,
            'phone' => '+998 90 555 12 34',
            'telegram_chat_id' => '@rustam_karimov_uz',
            'avatar_color' => '#0B6B45',
        ]);

        $studentUser = User::create([
            'name' => 'Karimov Anvar',
            'email' => 'student@primescholar.uz',
            'password' => $pw,
            'role' => 'student',
            'branch_id' => $b1->id,
            'phone' => '+998 90 555 12 35',
            'avatar_color' => '#3B3FD9',
        ]);

        // 6. Bus Routes
        $bus1 = BusRoute::create([
            'branch_id' => $b1->id, 'name' => '1-marshrut: Chilonzor — Novza — Maktab',
            'plate_number' => '01 A 774 PS', 'driver_name' => 'Otabek Xolmatov',
            'driver_phone' => '+998 93 400 11 22',
            'stops_json' => ['Chilonzor metro', 'Novza bekati', 'Bunyodkor maydoni', 'Prime Scholar Chilonzor'],
            'departure_time' => '07:25',
        ]);
        $bus2 = BusRoute::create([
            'branch_id' => $b2->id, 'name' => '2-marshrut: Yunusobod 11 — Bodomzor — Maktab',
            'plate_number' => '01 B 512 PS', 'driver_name' => 'Shuhrat Qosimov',
            'driver_phone' => '+998 93 400 33 44',
            'stops_json' => ['Yunusobod 11-kvartal', 'Mega Planet', 'Bodomzor', 'Prime Scholar Yunusobod'],
            'departure_time' => '07:20',
        ]);
        $bus3 = BusRoute::create([
            'branch_id' => $b3->id, 'name' => '3-marshrut: Qorasuv — Buyuk Ipak Yo\'li — Maktab',
            'plate_number' => '01 C 309 PS', 'driver_name' => 'Rustam Normatov',
            'driver_phone' => '+998 93 400 55 66',
            'stops_json' => ['Qorasuv-1', 'TashSelMash', 'Buyuk Ipak Yo\'li', 'Prime Scholar Mirzo Ulug\'bek'],
            'departure_time' => '07:30',
        ]);

        // 7. School Classes & Intensive Groups
        $classes = [
            SchoolClass::create(['branch_id' => $b1->id, 'academic_year_id' => $year->id, 'name' => '9-B', 'grade_level' => 9, 'type' => 'intensive_math', 'homeroom_teacher_id' => $teachers[0]->id, 'room_id' => $rooms[0]->id, 'max_students' => 24]),
            SchoolClass::create(['branch_id' => $b1->id, 'academic_year_id' => $year->id, 'name' => '7-A', 'grade_level' => 7, 'type' => 'regular', 'homeroom_teacher_id' => $teachers[1]->id, 'room_id' => $rooms[1]->id, 'max_students' => 24]),
            SchoolClass::create(['branch_id' => $b1->id, 'academic_year_id' => $year->id, 'name' => '11-A', 'grade_level' => 11, 'type' => 'stem', 'homeroom_teacher_id' => $teachers[2]->id, 'room_id' => $rooms[2]->id, 'max_students' => 22]),
            SchoolClass::create(['branch_id' => $b2->id, 'academic_year_id' => $year->id, 'name' => '8-A', 'grade_level' => 8, 'type' => 'intensive_english', 'homeroom_teacher_id' => $teachers[3]->id, 'room_id' => $rooms[4]->id, 'max_students' => 24]),
            SchoolClass::create(['branch_id' => $b2->id, 'academic_year_id' => $year->id, 'name' => '10-B', 'grade_level' => 10, 'type' => 'regular', 'homeroom_teacher_id' => $teachers[4]->id, 'room_id' => $rooms[5]->id, 'max_students' => 24]),
            SchoolClass::create(['branch_id' => $b3->id, 'academic_year_id' => $year->id, 'name' => '9-A', 'grade_level' => 9, 'type' => 'intensive_math', 'homeroom_teacher_id' => $teachers[5]->id, 'room_id' => $rooms[7]->id, 'max_students' => 22]),
        ];

        // 8. Discounts & Grants
        DiscountGrant::insert([
            ['branch_id' => null, 'name' => 'Respublika Olimpiada g\'olibi', 'percent' => 50, 'type' => 'olympiad', 'description' => 'Fan olimpiadasida 1–3-o\'rin egalari uchun', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['branch_id' => null, 'name' => 'Ikkinchi farzand chegirmasi', 'percent' => 15, 'type' => 'sibling', 'description' => 'Bir oiladan 2 va undan ortiq o\'quvchi uchun', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['branch_id' => null, 'name' => 'Prime Scholar 100% Grant', 'percent' => 100, 'type' => 'grant', 'description' => 'Xalqaro musobaqa sovrindorlari uchun to\'liq grant', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['branch_id' => $b1->id, 'name' => 'Xodimlar farzandi chegirmasi', 'percent' => 30, 'type' => 'staff', 'description' => 'Maktab xodimlari farzandlari uchun', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 9. Students (realistic roster matching D2-Web & D2-Mobile)
        $studentsSpec = [
            // Chilonzor 9-B
            ['Karimov Anvar', $b1->id, $classes[0]->id, $studentUser->id, $parent1->id, $bus1->id, 'Karimov Rustam', '+998 90 555 12 34', 2800000, 0, null, 640, 'in'],
            ['Rahmatullayeva Madina', $b1->id, $classes[0]->id, null, null, $bus1->id, 'Rahmatullayev Farhod', '+998 90 321 44 11', 2800000, 50, 'Olimpiada g\'olibi (50%)', 890, 'in'],
            ['Yusupov Islombek', $b1->id, $classes[0]->id, null, null, $bus1->id, 'Yusupov Akmal', '+998 91 410 22 09', 2800000, 0, null, 510, 'in'],
            ['Saidova Sevinch', $b1->id, $classes[0]->id, null, null, null, 'Saidov Sherzod', '+998 93 111 78 90', 2800000, 15, 'Ikkinchi farzand (15%)', 720, 'in'],
            ['Olimov Behruz', $b1->id, $classes[0]->id, null, null, $bus1->id, 'Olimov Nodir', '+998 94 222 33 44', 2800000, 0, null, 415, 'out'],
            // Chilonzor 7-A
            ['Nazarova Dilfuza', $b1->id, $classes[1]->id, null, $parent1->id, $bus1->id, 'Nazarov Bahrom', '+998 90 555 88 21', 2800000, 15, 'Ikkinchi farzand (15%)', 560, 'in'],
            ['Xolmatov Aziz', $b1->id, $classes[1]->id, null, null, $bus1->id, 'Xolmatova Dildora', '+998 90 612 90 12', 2800000, 0, null, 380, 'in'],
            ['Mirzayeva Mohira', $b1->id, $classes[1]->id, null, null, null, 'Mirzayev Ulug\'bek', '+998 97 700 45 10', 2800000, 0, null, 690, 'in'],
            // Chilonzor 11-A
            ['Tursunov Sardor', $b1->id, $classes[2]->id, null, null, null, 'Tursunov Alisher', '+998 90 888 77 11', 2800000, 0, null, 495, 'in'],
            ['Abdullayeva Zarina', $b1->id, $classes[2]->id, null, null, $bus1->id, 'Abdullayev Kamol', '+998 93 901 22 33', 2800000, 50, 'Olimpiada g\'olibi (50%)', 940, 'in'],
            ['Qodirov Timur', $b1->id, $classes[2]->id, null, null, null, 'Qodirov Jamshid', '+998 91 333 19 88', 2800000, 0, null, 610, 'in'],
            // Yunusobod 8-A & 10-B
            ['Ergashev Diyorbek', $b2->id, $classes[3]->id, null, null, $bus2->id, 'Ergashev Sanjar', '+998 90 412 55 01', 2600000, 0, null, 580, 'in'],
            ['Murodova Shahzoda', $b2->id, $classes[3]->id, null, null, $bus2->id, 'Murodov Otabek', '+998 93 512 66 02', 2600000, 15, 'Ikkinchi farzand (15%)', 770, 'in'],
            ['Hasanov Javohir', $b2->id, $classes[3]->id, null, null, $bus2->id, 'Hasanov Murod', '+998 99 612 77 03', 2600000, 0, null, 440, 'in'],
            ['Ismoilova Laylo', $b2->id, $classes[4]->id, null, null, $bus2->id, 'Ismoilov Rustam', '+998 90 712 88 04', 2600000, 0, null, 810, 'in'],
            ['Sobirov Komiljon', $b2->id, $classes[4]->id, null, null, null, 'Sobirov Botir', '+998 91 812 99 05', 2600000, 0, null, 350, 'out'],
            // Mirzo Ulug'bek 9-A
            ['Normurodova Jasmina', $b3->id, $classes[5]->id, null, null, $bus3->id, 'Normurodov Ravshan', '+998 90 912 10 06', 2500000, 50, 'Olimpiada g\'olibi (50%)', 860, 'in'],
            ['To\'xtayev Umar', $b3->id, $classes[5]->id, null, null, $bus3->id, 'To\'xtayev Dilmurod', '+998 93 112 20 07', 2500000, 0, null, 530, 'in'],
            ['Shukurova Malika', $b3->id, $classes[5]->id, null, null, $bus3->id, 'Shukurov Jahongir', '+998 97 212 30 08', 2500000, 0, null, 620, 'in'],
            ['Umarov Shohrux', $b3->id, $classes[5]->id, null, null, null, 'Umarov Sherzod', '+998 94 312 40 09', 2500000, 0, null, 470, 'in'],
        ];

        $students = [];
        foreach ($studentsSpec as $idx => $st) {
            $students[] = Student::create([
                'full_name' => $st[0],
                'student_code' => sprintf('PS-2026-%04d', $idx + 1),
                'branch_id' => $st[1],
                'school_class_id' => $st[2],
                'user_id' => $st[3],
                'parent_id' => $st[4],
                'bus_route_id' => $st[5],
                'parent_name' => $st[6],
                'parent_phone' => $st[7],
                'birth_date' => now()->subYears(rand(13, 17))->subDays(rand(10, 300)),
                'monthly_tuition' => $st[8],
                'discount_percent' => $st[9],
                'discount_reason' => $st[10],
                'scholar_coins' => $st[11],
                'turniket_status' => $st[12],
                'last_turniket_at' => now()->setTime(8, rand(1, 24)),
                'status' => 'active',
            ]);
        }

        // 10. Invoices (6 months Jul-Dec 2026 for live analytics & debtors)
        $months = ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'];
        $methods = ['payme', 'click', 'uzum', 'transfer'];
        foreach ($months as $mIdx => $month) {
            foreach ($students as $sIdx => $student) {
                $disc = (int) round($student->monthly_tuition * ($student->discount_percent / 100));
                $net = $student->monthly_tuition - $disc;
                $isDec = ($month === '2026-12');

                if (!$isDec) {
                    $status = 'paid';
                    $paid = $net;
                    $dueDate = $month . '-10';
                    $paidAt = $month . '-0' . rand(2, 9) . ' 11:30:00';
                    $method = $methods[($sIdx + $mIdx) % count($methods)];
                } else {
                    // Make Karimov Anvar, Nazarova Dilfuza, Tursunov Sardor + 2 others debtors in Dec
                    if ($sIdx === 0) { // Karimov Anvar - 1,200,000 debt
                        $status = 'overdue'; $paid = $net - 1200000; $dueDate = '2026-11-29'; $paidAt = null; $method = 'payme';
                    } elseif ($sIdx === 5) { // Nazarova Dilfuza - 800,000 debt
                        $status = 'overdue'; $paid = $net - 800000; $dueDate = '2026-12-01'; $paidAt = null; $method = 'click';
                    } elseif ($sIdx === 8) { // Tursunov Sardor - 1,500,000 debt
                        $status = 'pending'; $paid = $net - 1500000; $dueDate = '2026-12-07'; $paidAt = null; $method = null;
                    } elseif (in_array($sIdx, [13, 15, 19], true)) {
                        $status = 'overdue'; $paid = (int) ($net * 0.4); $dueDate = '2026-11-30'; $paidAt = null; $method = null;
                    } else {
                        $status = 'paid'; $paid = $net; $dueDate = '2026-12-10'; $paidAt = now()->subDays(rand(1, 3)); $method = $methods[$sIdx % count($methods)];
                    }
                }

                Invoice::create([
                    'branch_id' => $student->branch_id,
                    'student_id' => $student->id,
                    'billing_month' => $month,
                    'amount' => $student->monthly_tuition,
                    'discount_amount' => $disc,
                    'net_amount' => $net,
                    'paid_amount' => max(0, $paid),
                    'status' => $status,
                    'due_date' => $dueDate,
                    'paid_at' => $paidAt,
                    'payment_method' => $method,
                ]);
            }
        }

        // 11. Weekly Timetable Slots (conflict-free)
        $times = [
            1 => ['08:30', '09:15'],
            2 => ['09:25', '10:10'],
            3 => ['10:25', '11:10'],
            4 => ['11:20', '12:05'],
            5 => ['12:45', '13:30'],
        ];
        $slotSeed = [
            // Class 9-B (Chilonzor)
            [$b1->id, $classes[0]->id, $subjects['MATH']->id, $teachers[0]->id, $rooms[0]->id, 1, 1],
            [$b1->id, $classes[0]->id, $subjects['ENG']->id, $teachers[1]->id, $rooms[0]->id, 1, 2],
            [$b1->id, $classes[0]->id, $subjects['CS']->id, $teachers[2]->id, $rooms[3]->id, 1, 3],
            [$b1->id, $classes[0]->id, $subjects['MATH']->id, $teachers[0]->id, $rooms[0]->id, 2, 1],
            [$b1->id, $classes[0]->id, $subjects['PHYS']->id, $teachers[3]->id, $rooms[1]->id, 2, 2],
            [$b1->id, $classes[0]->id, $subjects['ENG']->id, $teachers[1]->id, $rooms[0]->id, 3, 1],
            [$b1->id, $classes[0]->id, $subjects['MATH']->id, $teachers[0]->id, $rooms[0]->id, 3, 2],
            [$b1->id, $classes[0]->id, $subjects['CS']->id, $teachers[2]->id, $rooms[3]->id, 4, 1],
            [$b1->id, $classes[0]->id, $subjects['UZB']->id, $teachers[4]->id, $rooms[0]->id, 5, 2],
            // Class 7-A (Chilonzor)
            [$b1->id, $classes[1]->id, $subjects['ENG']->id, $teachers[1]->id, $rooms[1]->id, 1, 1],
            [$b1->id, $classes[1]->id, $subjects['MATH']->id, $teachers[0]->id, $rooms[1]->id, 1, 2],
            [$b1->id, $classes[1]->id, $subjects['CS']->id, $teachers[2]->id, $rooms[3]->id, 2, 1],
            [$b1->id, $classes[1]->id, $subjects['MATH']->id, $teachers[0]->id, $rooms[1]->id, 4, 2],
            // Class 8-A (Yunusobod)
            [$b2->id, $classes[3]->id, $subjects['PHYS']->id, $teachers[3]->id, $rooms[4]->id, 1, 1],
            [$b2->id, $classes[3]->id, $subjects['UZB']->id, $teachers[4]->id, $rooms[5]->id, 1, 2],
            [$b2->id, $classes[3]->id, $subjects['CHEM']->id, $teachers[5]->id, $rooms[6]->id, 2, 3],
            // Class 9-A (Mirzo Ulug'bek)
            [$b3->id, $classes[5]->id, $subjects['CHEM']->id, $teachers[5]->id, $rooms[7]->id, 1, 1],
            [$b3->id, $classes[5]->id, $subjects['MATH']->id, $teachers[0]->id, $rooms[8]->id, 2, 4],
        ];
        $createdSlots = [];
        foreach ($slotSeed as $sl) {
            $createdSlots[] = ScheduleSlot::create([
                'branch_id' => $sl[0], 'school_class_id' => $sl[1], 'subject_id' => $sl[2],
                'teacher_id' => $sl[3], 'room_id' => $sl[4], 'day_of_week' => $sl[5],
                'period_number' => $sl[6], 'start_time' => $times[$sl[6]][0], 'end_time' => $times[$sl[6]][1],
            ]);
        }

        // 12. Substitutions (Zamena)
        Substitution::create([
            'branch_id' => $b1->id,
            'schedule_slot_id' => $createdSlots[1]->id,
            'date' => today(),
            'absent_teacher_id' => $teachers[1]->id,
            'substitute_teacher_id' => null,
            'status' => 'open',
            'extra_pay' => 150000,
            'reason' => 'Respublika IELTS seminarida ishtirok etmoqda',
        ]);
        Substitution::create([
            'branch_id' => $b1->id,
            'schedule_slot_id' => $createdSlots[0]->id,
            'date' => today()->subDay(),
            'absent_teacher_id' => $teachers[0]->id,
            'substitute_teacher_id' => $teachers[2]->id,
            'status' => 'completed',
            'extra_pay' => 150000,
            'reason' => 'Metodik kengash yig\'ilishi',
        ]);

        // 13. HR Checkins
        foreach ($teachers as $idx => $t) {
            HrCheckin::create([
                'branch_id' => $t->branch_id,
                'user_id' => $t->id,
                'date' => today(),
                'check_in_at' => today()->setTime(7, 45 + ($idx * 4)),
                'check_out_at' => null,
                'method' => $idx % 2 === 0 ? 'face_id' : 'qr_code',
                'status' => $idx === 3 ? 'late' : 'on_time',
                'punctuality_score' => $idx === 3 ? 82 : 100,
            ]);
        }

        // 14. Canteen Menus (Mon-Sat) & Logs
        $menus = [
            [1, 'Suli bo\'tqasi, pishloqli buterbrod, kakoo', 'Tovuq sho\'rva, grechka + kotlet, vitaminli salat', 'Olma, tvorogli bulochka, kompot', 1520],
            [2, 'Omlet, ko\'k choy, asal va non', 'Mastava, palov (parhez), achichuk salat', 'Banan, yogurt, pechenye', 1640],
            [3, 'Tvorog, smetana, saryog\'li non, choy', 'Sabzavotli krem-sho\'rva, baliq filesi + pyure', 'Kefir, olma pirogi', 1480],
            [4, 'Mannaya bo\'tqa, qaynatilgan tuxum, sharbat', 'Borshch, dimlama tovuq, bodring-pomidor', 'Nok, sutli kokteyl', 1550],
            [5, 'Pankeyk, murabbo, issiq sut', 'Qaynatma sho\'rva, makaron bolognese, salat', 'Mandarin, quruq meva aralashmasi', 1590],
            [6, 'Syrniki, smetana, limonli choy', 'Moshxo\'rda, tovuq shashlik + guruch, salat', 'Mevali salat, sharbat', 1510],
        ];
        foreach ($menus as $m) {
            CanteenMenu::create([
                'branch_id' => null, 'day_of_week' => $m[0],
                'breakfast' => $m[1], 'lunch' => $m[2], 'snack' => $m[3], 'calories' => $m[4],
            ]);
        }
        foreach (array_slice($students, 0, 10) as $st) {
            CanteenLog::create([
                'branch_id' => $st->branch_id, 'student_id' => $st->id,
                'meal_type' => 'breakfast', 'served_at' => today()->setTime(8, 10), 'status' => 'served',
            ]);
            CanteenLog::create([
                'branch_id' => $st->branch_id, 'student_id' => $st->id,
                'meal_type' => 'lunch', 'served_at' => today()->setTime(12, 20), 'status' => 'served',
            ]);
        }

        // 15. Bus & Turniket Logs
        foreach ($students as $i => $st) {
            TurniketLog::create([
                'branch_id' => $st->branch_id, 'student_id' => $st->id,
                'direction' => 'in', 'gate_name' => 'Asosiy turniket #1',
                'method' => $i % 2 === 0 ? 'qr' : 'face_id',
                'logged_at' => today()->setTime(8, 5 + ($i % 20)),
            ]);
            if ($st->bus_route_id) {
                BusLog::create([
                    'branch_id' => $st->branch_id, 'bus_route_id' => $st->bus_route_id,
                    'student_id' => $st->id, 'action' => 'boarded',
                    'stop_name' => 'Asosiy bekat', 'logged_at' => today()->setTime(7, 35),
                ]);
                BusLog::create([
                    'branch_id' => $st->branch_id, 'bus_route_id' => $st->bus_route_id,
                    'student_id' => $st->id, 'action' => 'alighted',
                    'stop_name' => 'Maktab hovlisi', 'logged_at' => today()->setTime(8, 3),
                ]);
            }
        }

        // 16. Attendances & Grades (with realistic topic performance for AI Weak-Spot Detector!)
        foreach ($students as $idx => $st) {
            Attendance::create([
                'branch_id' => $st->branch_id, 'school_class_id' => $st->school_class_id,
                'student_id' => $st->id, 'teacher_id' => $teachers[0]->id,
                'date' => today(),
                'status' => $idx === 4 ? 'sick' : ($idx === 15 ? 'late' : 'present'),
                'reason' => $idx === 4 ? 'Tibbiy ma\'lumotnoma ilova qilingan (Shamollash)' : ($idx === 15 ? 'Tirbandlik sabab 10 daqiqa kechikdi' : null),
            ]);
        }

        $gradeSamples = [
            // Class 9-B Matematika — weak topic: Kvadrat tenglamalar (so AI spots it!)
            [$students[0], $subjects['MATH'], $teachers[0], 'Kvadrat tenglamalar', '5_point', 62, '3', 'Diskriminant formulasida xato bor, qo\'shimcha mashq kerak'],
            [$students[1], $subjects['MATH'], $teachers[0], 'Kvadrat tenglamalar', '100_point', 95, '95', 'A\'lo yechim, olimpiada darajasi'],
            [$students[2], $subjects['MATH'], $teachers[0], 'Kvadrat tenglamalar', '5_point', 58, '3', 'Ildizlarni topishda ikkilanish bor'],
            [$students[3], $subjects['MATH'], $teachers[0], 'Kvadrat tenglamalar', 'letter', 65, 'C+', 'Asosiy qoidani tushundi, misollar yetishmaydi'],
            [$students[4], $subjects['MATH'], $teachers[0], 'Kvadrat tenglamalar', '5_point', 55, '3', 'Takrorlash zarur'],
            // Strong topics for Karimov Anvar & class
            [$students[0], $subjects['CS'], $teachers[2], 'Python algoritmlari', '100_point', 94, '94', 'Juda tez va toza kod yozdi!'],
            [$students[0], $subjects['ENG'], $teachers[1], 'IELTS Speaking Part 2', 'letter', 90, 'A', 'Ravon talaffuz va boy lug\'at'],
            [$students[0], $subjects['PHYS'], $teachers[3], 'Nyuton qonunlari', '5_point', 85, '4', 'Tajriba hisoboti yaxshi'],
            [$students[1], $subjects['ENG'], $teachers[1], 'Academic Essay Writing', 'letter', 96, 'A+', 'Namuna darajasidagi esse'],
            [$students[5], $subjects['ENG'], $teachers[1], 'Passive Voice', '100_point', 61, '61', 'Zamonlarni almashtirishda xato'],
            [$students[6], $subjects['ENG'], $teachers[1], 'Passive Voice', '100_point', 58, '58', 'Mashqlar yetarli emas'],
            [$students[8], $subjects['MATH'], $teachers[0], 'Logarifmik tenglamalar', '100_point', 88, '88', 'Yaxshi tayyorgarlik'],
            [$students[9], $subjects['MATH'], $teachers[0], 'Logarifmik tenglamalar', '100_point', 98, '98', 'Mukammal natija'],
        ];
        foreach ($gradeSamples as $i => $g) {
            Grade::create([
                'branch_id' => $g[0]->branch_id,
                'school_class_id' => $g[0]->school_class_id,
                'student_id' => $g[0]->id,
                'subject_id' => $g[1]->id,
                'teacher_id' => $g[2]->id,
                'topic' => $g[3],
                'scale_type' => $g[4],
                'score_numeric' => $g[5],
                'score_display' => $g[6],
                'comment' => $g[7],
                'graded_at' => now()->subDays($i % 6),
            ]);
        }

        // 17. Homeworks, Submissions & Lesson Materials
        $hw1 = Homework::create([
            'branch_id' => $b1->id, 'school_class_id' => $classes[0]->id, 'subject_id' => $subjects['MATH']->id,
            'teacher_id' => $teachers[0]->id, 'title' => 'Kvadrat tenglamalar: 15 ta amaliy masala',
            'description' => 'Darslik 84-betdagi 1–15 misollarni daftarlarga yeching va yechim qadamlarini tushuntirib rasmga olib yuklang.',
            'media_type' => 'image', 'media_url' => null, 'deadline' => now()->addDays(2), 'max_score' => 100,
        ]);
        $hw2 = Homework::create([
            'branch_id' => $b1->id, 'school_class_id' => $classes[0]->id, 'subject_id' => $subjects['ENG']->id,
            'teacher_id' => $teachers[1]->id, 'title' => 'IELTS Speaking: 2 daqiqalik audio javob',
            'description' => '"Describe a technology that helps education" mavzusida 2 daqiqalik ovozli xabar yozib yuboring.',
            'media_type' => 'audio', 'media_url' => null, 'deadline' => now()->addDays(1), 'max_score' => 100,
        ]);
        HomeworkSubmission::create([
            'homework_id' => $hw1->id, 'student_id' => $students[0]->id,
            'content' => 'Barcha 15 ta masala yechildi, 12-masalada Vieta teoremasidan foydalandim.',
            'submitted_at' => now()->subHours(3), 'is_late' => false, 'score' => 92, 'feedback' => 'Barakalla Anvar!',
        ]);
        HomeworkSubmission::create([
            'homework_id' => $hw1->id, 'student_id' => $students[2]->id,
            'content' => '1–10 masalalar yechildi.', 'submitted_at' => now()->addHours(5), 'is_late' => true, 'score' => 70, 'feedback' => 'Kechikib topshirildi.',
        ]);

        LessonMaterial::insert([
            ['branch_id' => $b1->id, 'school_class_id' => $classes[0]->id, 'subject_id' => $subjects['MATH']->id, 'teacher_id' => $teachers[0]->id, 'title' => 'Kvadrat tenglamalar va Vieta teoremasi (Taqdimot)', 'file_type' => 'pptx', 'file_url' => '#material-math-9b', 'summary' => 'Darsda ishlatilgan 22 slaydli interaktiv taqdimot va tezkor formulalar jadvali.', 'created_at' => now()->subDay(), 'updated_at' => now()->subDay()],
            ['branch_id' => $b1->id, 'school_class_id' => $classes[0]->id, 'subject_id' => $subjects['CS']->id, 'teacher_id' => $teachers[2]->id, 'title' => 'Python: Rekursiya va Dinamik dasturlash konspekti', 'file_type' => 'pdf', 'file_url' => '#material-cs-9b', 'summary' => 'Kod namunalari, blok-sxemalar va olimpiada masalalari to\'plami.', 'created_at' => now()->subHours(5), 'updated_at' => now()->subHours(5)],
            ['branch_id' => $b1->id, 'school_class_id' => $classes[1]->id, 'subject_id' => $subjects['ENG']->id, 'teacher_id' => $teachers[1]->id, 'title' => 'Passive Voice — Qisqa video dars va mashqlar', 'file_type' => 'video', 'file_url' => '#material-eng-7a', 'summary' => 'Darsga kelmagan o\'quvchilar uchun 12 daqiqalik tushuntirish konspekti.', 'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)],
        ]);

        // 18. Behavior Tags, Bookings, Internal Chat
        BehaviorTag::insert([
            ['branch_id' => $b1->id, 'student_id' => $students[0]->id, 'teacher_id' => $teachers[2]->id, 'tag' => '#lider', 'polarity' => 'positive', 'coins_delta' => 20, 'note' => 'Jamoaviy hackathon loyihasini a\'lo boshqardi', 'created_at' => now()->subHours(4), 'updated_at' => now()->subHours(4)],
            ['branch_id' => $b1->id, 'student_id' => $students[1]->id, 'teacher_id' => $teachers[0]->id, 'tag' => '#yordamchi', 'polarity' => 'positive', 'coins_delta' => 15, 'note' => 'Sinfdoshlariga algebra misollarida yordam berdi', 'created_at' => now()->subHours(6), 'updated_at' => now()->subHours(6)],
            ['branch_id' => $b1->id, 'student_id' => $students[4]->id, 'teacher_id' => $teachers[0]->id, 'tag' => '#intizom_buzildi', 'polarity' => 'warning', 'coins_delta' => -5, 'note' => 'Dars paytida telefonga chalg\'idi', 'created_at' => now()->subDay(), 'updated_at' => now()->subDay()],
        ]);

        BookingSlot::insert([
            ['branch_id' => $b1->id, 'teacher_id' => $teachers[0]->id, 'date' => today()->addDay(), 'start_time' => '14:00', 'end_time' => '14:30', 'mode' => 'online', 'meeting_link' => 'https://meet.primescholar.uz/math-9b', 'parent_id' => $parent1->id, 'student_id' => $students[0]->id, 'status' => 'booked', 'topic' => '2-chorak matematika tayyorgarligi', 'created_at' => now(), 'updated_at' => now()],
            ['branch_id' => $b1->id, 'teacher_id' => $teachers[0]->id, 'date' => today()->addDay(), 'start_time' => '15:00', 'end_time' => '15:30', 'mode' => 'offline', 'meeting_link' => null, 'parent_id' => null, 'student_id' => null, 'status' => 'available', 'topic' => null, 'created_at' => now(), 'updated_at' => now()],
            ['branch_id' => $b1->id, 'teacher_id' => $teachers[1]->id, 'date' => today()->addDays(2), 'start_time' => '16:00', 'end_time' => '16:30', 'mode' => 'online', 'meeting_link' => 'https://meet.primescholar.uz/ielts-pro', 'parent_id' => null, 'student_id' => null, 'status' => 'available', 'topic' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        InternalMessage::insert([
            ['branch_id' => $b1->id, 'sender_id' => $director->id, 'channel' => 'management', 'title' => '2-chorak yakuniy nazorat ishlari jadvali', 'body' => 'Barcha fan o\'qituvchilari 18-dekabrgacha AI Test Generator orqali A/B/C/D variantlarni tasdiqlashga topshirsinlar.', 'is_urgent' => true, 'created_at' => now()->subHours(2), 'updated_at' => now()->subHours(2)],
            ['branch_id' => $b1->id, 'sender_id' => $teachers[0]->id, 'channel' => 'metodbirlashma', 'title' => 'Matematika metodbirlashma yig\'ilishi', 'body' => 'Juma kuni soat 15:00 da 9-sinflarda kvadrat tenglamalar bo\'yicha qo\'shimcha ochiq dars metodikasini muhokama qilamiz.', 'is_urgent' => false, 'created_at' => now()->subHours(5), 'updated_at' => now()->subHours(5)],
            ['branch_id' => null, 'sender_id' => $director->id, 'channel' => 'announcements', 'title' => 'Yangi yil STEM festivali', 'body' => '24-dekabr kuni barcha 3 filial ishtirokida Robototexnika va Matematika festivali o\'tkaziladi.', 'is_urgent' => false, 'created_at' => now()->subDay(), 'updated_at' => now()->subDay()],
        ]);

        // 19. Clubs, Certificates, Surveys, Telegram Notifications
        $club1 = Club::create(['branch_id' => $b1->id, 'name' => 'Robototexnika va Arduino', 'coach_name' => 'Jasur Rustamov', 'schedule_text' => 'Dush / Chor · 15:00', 'room_name' => '204-xona (IT Lab)', 'capacity' => 16, 'monthly_fee' => 0, 'category' => 'STEM']);
        $club2 = Club::create(['branch_id' => $b1->id, 'name' => 'IELTS Speaking Club', 'coach_name' => 'Sardorbek Alimov', 'schedule_text' => 'Sesh / Pay · 15:30', 'room_name' => '101-xona', 'capacity' => 18, 'monthly_fee' => 0, 'category' => 'Languages']);
        $club3 = Club::create(['branch_id' => $b1->id, 'name' => 'Shaxmat Akademiyasi', 'coach_name' => 'Akmal Qosimov', 'schedule_text' => 'Chor / Juma · 16:00', 'room_name' => 'Kutubxona zali', 'capacity' => 20, 'monthly_fee' => 250000, 'category' => 'Sport']);
        $club1->students()->attach($students[0]->id, ['enrolled_at' => now()->subMonth()]);

        Certificate::create([
            'branch_id' => $b1->id, 'student_id' => $students[0]->id, 'requested_by_id' => $parent1->id,
            'code' => 'PS-CERT-2026-8841', 'purpose' => 'Bank / Elchixona uchun o\'qish joyidan ma\'lumotnoma', 'issued_at' => now()->subDays(2),
        ]);

        ParentSurvey::insert([
            ['branch_id' => $b1->id, 'parent_id' => $parent1->id, 'teacher_id' => $teachers[0]->id, 'month' => '2026-12', 'facility_rating' => 5, 'canteen_rating' => 5, 'teacher_rating' => 5, 'comment' => 'Turniket xabarlari va AI oylik hisobot juda qulay!', 'is_anonymous' => true, 'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)],
            ['branch_id' => $b1->id, 'parent_id' => null, 'teacher_id' => $teachers[1]->id, 'month' => '2026-12', 'facility_rating' => 5, 'canteen_rating' => 4, 'teacher_rating' => 5, 'comment' => 'Ingliz tili darslari sifati zo\'r, oshxonada meva ko\'proq bo\'lsa yaxshi.', 'is_anonymous' => true, 'created_at' => now()->subDay(), 'updated_at' => now()->subDay()],
        ]);

        TelegramNotification::insert([
            ['branch_id' => $b1->id, 'student_id' => $students[0]->id, 'recipient_phone' => '+998 90 555 12 34', 'category' => 'turniket', 'message' => '🟢 Karimov Anvar 08:05 da Chilonzor filiali Asosiy turniket #1 orqali maktabga kirdi.', 'action_links_json' => null, 'status' => 'sent', 'sent_at' => today()->setTime(8, 5), 'created_at' => today()->setTime(8, 5), 'updated_at' => today()->setTime(8, 5)],
            ['branch_id' => $b1->id, 'student_id' => $students[0]->id, 'recipient_phone' => '+998 90 555 12 34', 'category' => 'billing', 'message' => '💳 Hurmatli Karimov Rustam! 9-B sinf o\'quvchisi Karimov Anvar uchun dekabr oyi to\'lov qoldig\'i: 1 200 000 so\'m. Quyidagi havolalar orqali 1 bosishda to\'lang:', 'action_links_json' => json_encode(['payme' => 'https://checkout.paycom.uz/PS-INV-01', 'click' => 'https://my.click.uz/services/pay?merchant=primescholar', 'uzum' => 'https://uzumbank.uz/pay/primescholar']), 'status' => 'sent', 'sent_at' => now()->subHours(3), 'created_at' => now()->subHours(3), 'updated_at' => now()->subHours(3)],
            ['branch_id' => $b1->id, 'student_id' => $students[0]->id, 'recipient_phone' => '+998 90 555 12 34', 'category' => 'smart_report', 'message' => '✨ AI Haftalik Xulosa: Anvar Informatika (94%) va Ingliz tilida (A) a\'lo natija ko\'rsatdi va #lider nishonini oldi. Matematika fanidan "Kvadrat tenglamalar" mavzusini uyda 20 daqiqa takrorlash tavsiya etiladi.', 'action_links_json' => null, 'status' => 'sent', 'sent_at' => now()->subHours(1), 'created_at' => now()->subHours(1), 'updated_at' => now()->subHours(1)],
        ]);

        // 20. Gamification: Reward Store, Badges, Coin Transactions
        $r1 = RewardItem::create(['name' => 'Prime Scholar Brendlangan Futbolka', 'description' => '100% paxta, Indigo Enterprise kolleksiyasi', 'category' => 'merch', 'coin_cost' => 450, 'stock' => 18, 'icon' => 'shirt']);
        $r2 = RewardItem::create(['name' => '1 kun uy vazifasidan ozod kuponi', 'description' => 'Istalgan 1 ta fandan uy vazifasini o\'tkazib yuborish huquqi', 'category' => 'coupon', 'coin_cost' => 300, 'stock' => 50, 'icon' => 'ticket']);
        $r3 = RewardItem::create(['name' => 'Oshxonada Bepul Premium Tushlik', 'description' => 'Maxsus menyu + yangi siqilgan sharbat', 'category' => 'food', 'coin_cost' => 150, 'stock' => 40, 'icon' => 'utensils']);
        $r4 = RewardItem::create(['name' => 'Prime Scholar Metall Ruchka + Bloknot', 'description' => 'Sovg\'a qutisida gravirovka qilingan to\'plam', 'category' => 'merch', 'coin_cost' => 220, 'stock' => 35, 'icon' => 'pen']);
        $r5 = RewardItem::create(['name' => 'Bestseller IT / Matematika Kitobi', 'description' => 'Maktab kutubxonasi do\'konidan tanlangan kitob', 'category' => 'book', 'coin_cost' => 380, 'stock' => 14, 'icon' => 'book']);

        $bg1 = Badge::create(['code' => 'best_math', 'name' => 'Oyning eng yaxshi matematigi', 'description' => 'Matematikadan 95%+ o\'rtacha natija', 'icon' => 'trophy', 'color' => '#3B3FD9', 'criteria_text' => 'O\'rtacha ball ≥ 95']);
        $bg2 = Badge::create(['code' => 'full_attendance', 'name' => '100% Davomat', 'description' => 'Bir oy davomida kechikmasdan va qoldirmasdan qatnashdi', 'icon' => 'shield', 'color' => '#0B6B45', 'criteria_text' => '0 ta qoldirilgan dars']);
        $bg3 = Badge::create(['code' => 'bookworm', 'name' => 'Kitobxon', 'description' => 'Oyiga 3 ta kitob o\'qib taqriz topshirdi', 'icon' => 'book', 'color' => '#B45309', 'criteria_text' => '3+ kitob taqrizi']);
        $bg4 = Badge::create(['code' => 'olympiad_star', 'name' => 'Olimpiada Yulduzi', 'description' => 'Shahar yoki respublika bosqichi sovrindori', 'icon' => 'star', 'color' => '#7C3AED', 'criteria_text' => 'Olimpiada diplomi']);

        $students[0]->badges()->attach([$bg2->id => ['awarded_at' => now()->subDays(5)], $bg3->id => ['awarded_at' => now()->subDays(12)]]);
        $students[1]->badges()->attach([$bg1->id => ['awarded_at' => now()->subDays(3)], $bg4->id => ['awarded_at' => now()->subDays(20)]]);
        $students[9]->badges()->attach([$bg1->id => ['awarded_at' => now()->subDays(4)], $bg2->id => ['awarded_at' => now()->subDays(7)]]);

        CoinTransaction::insert([
            ['branch_id' => $b1->id, 'student_id' => $students[0]->id, 'amount' => 25, 'type' => 'earn', 'source' => 'grade', 'description' => 'Informatika: Python algoritmlari (94 ball)', 'created_at' => now()->subHours(6), 'updated_at' => now()->subHours(6)],
            ['branch_id' => $b1->id, 'student_id' => $students[0]->id, 'amount' => 20, 'type' => 'earn', 'source' => 'behavior', 'description' => 'Teg: #lider (Jamoaviy hackathon)', 'created_at' => now()->subHours(4), 'updated_at' => now()->subHours(4)],
            ['branch_id' => $b1->id, 'student_id' => $students[1]->id, 'amount' => 100, 'type' => 'earn', 'source' => 'olympiad', 'description' => 'Shahar matematika olimpiadasi 1-o\'rin', 'created_at' => now()->subDays(3), 'updated_at' => now()->subDays(3)],
        ]);

        RewardRedemption::create([
            'branch_id' => $b1->id, 'student_id' => $students[1]->id, 'reward_item_id' => $r2->id,
            'coin_cost' => $r2->coin_cost, 'voucher_code' => 'PS-VCH-9942', 'status' => 'active',
        ]);

        // 21. Sample AI Generation & Audit Logs & Demo Request
        AiGeneration::create([
            'branch_id' => $b1->id, 'user_id' => $teachers[0]->id, 'module' => 'smart_report',
            'title' => 'AI Smart Report: Karimov Anvar (9-B)',
            'input_json' => ['student_id' => $students[0]->id],
            'output_json' => ['summary' => 'Hurmatli ota-ona! Anvar bu hafta Informatika (94%) va Ingliz tili (A) fanlarida yuqori natija ko\'rsatdi hamda #lider e\'tirofiga sazovor bo\'ldi. Matematika fanidan "Kvadrat tenglamalar" mavzusida 3 ball oldi — uy sharoitida 5 ta misolni birgalikda takrorlash tavsiya etiladi.'],
            'target_student_id' => $students[0]->id,
        ]);

        AuditLog::insert([
            ['branch_id' => $b1->id, 'user_id' => $teachers[0]->id, 'user_name' => $teachers[0]->name, 'user_role' => 'teacher', 'action' => 'grade.created', 'entity_type' => 'Grade', 'entity_id' => 1, 'old_values_json' => null, 'new_values_json' => json_encode(['student' => 'Karimov Anvar', 'subject' => 'Matematika', 'score' => '3']), 'ip_address' => '127.0.0.1', 'created_at' => now()->subHours(3), 'updated_at' => now()->subHours(3)],
            ['branch_id' => $b1->id, 'user_id' => $director->id, 'user_name' => $director->name, 'user_role' => 'director', 'action' => 'substitution.assigned', 'entity_type' => 'Substitution', 'entity_id' => 2, 'old_values_json' => json_encode(['status' => 'open']), 'new_values_json' => json_encode(['status' => 'completed', 'substitute' => 'Jasur Rustamov', 'extra_pay' => 150000]), 'ip_address' => '127.0.0.1', 'created_at' => now()->subHours(2), 'updated_at' => now()->subHours(2)],
            ['branch_id' => $b1->id, 'user_id' => $director->id, 'user_name' => $director->name, 'user_role' => 'director', 'action' => 'billing.reminder_sent', 'entity_type' => 'Invoice', 'entity_id' => 101, 'old_values_json' => null, 'new_values_json' => json_encode(['student' => 'Karimov Anvar', 'channel' => 'Telegram Bot', 'providers' => ['Payme', 'Click', 'Uzum']]), 'ip_address' => '127.0.0.1', 'created_at' => now()->subHour(), 'updated_at' => now()->subHour()],
        ]);

        DemoRequest::create([
            'school_name' => 'Al-Xorazmiy Xususiy Maktabi', 'contact_name' => 'Jamshidbek Sobirov',
            'phone' => '+998 90 777 88 99', 'branches_count' => 3, 'students_count' => 950,
            'message' => 'Multi-branch billing va AI OMR skanerni sinab ko\'rmoqchimiz.', 'status' => 'new',
        ]);
    }
}
