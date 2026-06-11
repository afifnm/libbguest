<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    public function index(): View
    {
        $qrToken = QrToken::getOrCreateToday();
        $visitUrl = url('/kunjungan?t=' . $qrToken->token);
        $qrSvg = QrCode::format('svg')->size(400)->generate($visitUrl);

        return view('admin.qr', compact('qrToken', 'visitUrl', 'qrSvg'));
    }

    public function regenerate(): RedirectResponse
    {
        QrToken::regenerateToday();

        return redirect()->route('admin.qr')->with('success', 'QR Code berhasil diperbarui.');
    }
}
