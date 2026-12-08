<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Service;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'currencyCount' => Currency::count(),
            'activeCurrencyCount' => Currency::where('is_active', true)->count(),
            'serviceCount' => Service::count(),
            'ratesUpdatedAt' => Currency::max('updated_at'),
        ]);
    }
}
