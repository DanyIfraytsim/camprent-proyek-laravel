<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** KF-16: tarif denda harian dan rekening tujuan transfer. */
class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'dailyFine' => (int) Setting::get('daily_fine', 0),
            'bankAccount' => Setting::get('bank_account', ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'daily_fine' => ['required', 'integer', 'min:0', 'max:10000000'],
            'bank_account' => ['nullable', 'string', 'max:300'],
        ]);

        Setting::put('daily_fine', $data['daily_fine']);
        Setting::put('bank_account', $data['bank_account'] ?? '');

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
