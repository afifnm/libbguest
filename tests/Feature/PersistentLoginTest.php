<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PersistentLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
            $table->rememberToken();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_admin_login_always_creates_persistent_login_cookie(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ]);

        $recallerName = Auth::guard('web')->getRecallerName();

        $response
            ->assertRedirect(route('admin.dashboard'))
            ->assertCookie($recallerName)
            ->assertCookieNotExpired($recallerName);

        $this->assertNotNull($admin->fresh()->getRememberToken());

        $rememberCookie = $response->getCookie($recallerName)->getValue();

        $this->app['session']->flush();
        Auth::forgetGuards();

        $this->withCookie($recallerName, $rememberCookie)
            ->get(route('admin.login'))
            ->assertRedirect('/');

        $this->assertTrue(Auth::guard('web')->viaRemember());
    }

    public function test_student_login_creates_persistent_login_cookie(): void
    {
        $student = Student::query()->create([
            'nis' => '1234567890',
            'name' => 'Siswa Test',
            'entry_year' => 2026,
            'major_code' => 'PPLG',
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'nis' => $student->nis,
        ]);

        $recallerName = Auth::guard('student')->getRecallerName();

        $response
            ->assertRedirect(route('student.catalog'))
            ->assertCookie($recallerName)
            ->assertCookieNotExpired($recallerName);

        $this->assertNotNull($student->fresh()->getRememberToken());

        $rememberCookie = $response->getCookie($recallerName)->getValue();

        $this->app['session']->flush();
        Auth::forgetGuards();

        $this->withCookie($recallerName, $rememberCookie)
            ->get(route('login'))
            ->assertRedirect('/');

        $this->assertTrue(Auth::guard('student')->viaRemember());
    }
}
