<?php

namespace Tests\Feature;

use App\Models\QrToken;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QrTokenExpirationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('qr_tokens');
        Schema::create('qr_tokens', function (Blueprint $table): void {
            $table->id();
            $table->char('token', 40)->unique();
            $table->date('valid_date')->unique();
            $table->timestamp('expires_at')->nullable()->index();
            $table->unsignedSmallInteger('duration_value')->default(1);
            $table->string('duration_unit', 10)->default('month');
            $table->timestamp('created_at')->nullable();
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        Schema::dropIfExists('qr_tokens');

        parent::tearDown();
    }

    public function test_qr_token_remains_valid_until_configured_expiration(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-29 08:00:00', 'Asia/Jakarta'));

        $qrToken = QrToken::regenerate(1, 'month');

        $this->assertSame('2026-08-29 08:00:00', $qrToken->expires_at->format('Y-m-d H:i:s'));
        $this->assertTrue(QrToken::isValid($qrToken->token));

        Carbon::setTestNow(Carbon::parse('2026-08-29 07:59:59', 'Asia/Jakarta'));
        $this->assertTrue(QrToken::isValid($qrToken->token));

        Carbon::setTestNow(Carbon::parse('2026-08-29 08:00:00', 'Asia/Jakarta'));
        $this->assertFalse(QrToken::isValid($qrToken->token));
    }

    public function test_regenerating_qr_invalidates_the_previous_active_token(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-29 08:00:00', 'Asia/Jakarta'));

        $oldToken = QrToken::regenerate(1, 'month');
        $newToken = QrToken::regenerate(2, 'week');

        $this->assertNotSame($oldToken->token, $newToken->token);
        $this->assertFalse(QrToken::isValid($oldToken->token));
        $this->assertTrue(QrToken::isValid($newToken->token));
        $this->assertSame(2, $newToken->duration_value);
        $this->assertSame('week', $newToken->duration_unit);
        $this->assertDatabaseCount('qr_tokens', 1);
    }
}
