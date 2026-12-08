<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Service;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $missing = collect(['email' => 'Email', 'vision' => 'Visi', 'mission' => 'Misi', 'history' => 'Sejarah'])
            ->filter(fn ($label, $key) => blank(Setting::get($key)))
            ->values()->all();

        return view('admin.dashboard', [
            'currencies' => Currency::orderBy('sort_order')->orderBy('code')->get(),
            'currencyCount' => Currency::count(),
            'visibleCurrencyCount' => Currency::active()->count(),
            'serviceCount' => Service::where('is_active', true)->count(),
            'ratesUpdatedAt' => Currency::active()->max('updated_at'),
            'licenseNumber' => Setting::get('license_number'),
            'missing' => $missing,
        ]);
    }
}
