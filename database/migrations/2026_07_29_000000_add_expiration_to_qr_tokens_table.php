<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qr_tokens', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('valid_date');
            $table->unsignedSmallInteger('duration_value')->default(1)->after('expires_at');
            $table->string('duration_unit', 10)->default('month')->after('duration_value');
            $table->index('expires_at');
        });

        DB::table('qr_tokens')
            ->select(['id', 'valid_date'])
            ->orderBy('id')
            ->get()
            ->each(function (object $qrToken): void {
                DB::table('qr_tokens')
                    ->where('id', $qrToken->id)
                    ->update([
                        'expires_at' => Carbon::parse($qrToken->valid_date, 'Asia/Jakarta')->endOfDay(),
                        'duration_value' => 1,
                        'duration_unit' => 'day',
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('qr_tokens', function (Blueprint $table) {
            $table->dropIndex(['expires_at']);
            $table->dropColumn(['expires_at', 'duration_value', 'duration_unit']);
        });
    }
};
