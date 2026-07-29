<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class VisitIndexTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-07-29 10:00:00', 'Asia/Jakarta'));

        Schema::dropIfExists('visits');
        Schema::dropIfExists('students');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->string('nis', 20)->unique();
            $table->string('name', 100);
            $table->unsignedSmallInteger('entry_year');
            $table->string('major_code', 20)->default('');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('visits', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->date('visit_date');
            $table->dateTime('visited_at');
            $table->unique(['student_id', 'visit_date']);
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        Schema::dropIfExists('visits');
        Schema::dropIfExists('students');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_guest_is_redirected_from_visit_index(): void
    {
        $this->get(route('admin.visits.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_filter_visits_and_see_matching_statistics(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'secret-password',
        ]);

        $andi = Student::create([
            'nis' => '10001',
            'name' => 'Andi Pratama',
            'entry_year' => 2025,
            'major_code' => 'RPL',
            'is_active' => true,
        ]);

        $budi = Student::create([
            'nis' => '10002',
            'name' => 'Budi Santoso',
            'entry_year' => 2025,
            'major_code' => 'TKJ',
            'is_active' => true,
        ]);

        Visit::create([
            'student_id' => $andi->id,
            'visit_date' => '2026-07-28',
            'visited_at' => '2026-07-28 08:15:00',
        ]);
        Visit::create([
            'student_id' => $andi->id,
            'visit_date' => '2026-07-29',
            'visited_at' => '2026-07-29 09:10:00',
        ]);
        Visit::create([
            'student_id' => $budi->id,
            'visit_date' => '2026-07-29',
            'visited_at' => '2026-07-29 09:20:00',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.visits.index', [
            'search' => 'Andi',
            'major' => 'RPL',
            'from' => '2026-07-01',
            'to' => '2026-07-31',
        ]));

        $response
            ->assertOk()
            ->assertSee('Data Kunjungan')
            ->assertSee('Andi Pratama')
            ->assertDontSee('Budi Santoso')
            ->assertViewHas('stats', fn (array $stats) =>
                $stats['total'] === 2
                && $stats['unique_students'] === 1
                && $stats['today'] === 1
                && $stats['daily_average'] === 1.0
            )
            ->assertViewHas('visits', fn ($visits) => $visits->total() === 2);
    }
}
