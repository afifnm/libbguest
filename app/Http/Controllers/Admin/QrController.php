<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    public function index(): View
    {
        $qrToken = QrToken::getOrCreateActive();
        $visitUrl = url('/kunjungan?t=' . $qrToken->token);
        $qrSvg = QrCode::format('svg')
            ->size(400)
            ->margin(1)
            ->color(3, 105, 161)
            ->backgroundColor(255, 255, 255)
            ->generate($visitUrl);

        return view('admin.qr', compact('qrToken', 'visitUrl', 'qrSvg'));
    }

    public function regenerate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'duration_value' => ['required', 'integer', 'min:1'],
            'duration_unit' => ['required', 'in:day,week,month'],
        ]);

        $maximum = match ($data['duration_unit']) {
            'day' => 365,
            'week' => 52,
            'month' => 12,
        };

        if ($data['duration_value'] > $maximum) {
            throw ValidationException::withMessages([
                'duration_value' => "Durasi maksimal {$maximum} untuk satuan yang dipilih.",
            ]);
        }

        $qrToken = QrToken::regenerate(
            (int) $data['duration_value'],
            $data['duration_unit']
        );

        return redirect()->route('admin.qr')->with(
            'success',
            'QR Code diperbarui dan berlaku sampai '.$qrToken->expires_at->format('d/m/Y H:i').' WIB.'
        );
    }
}
