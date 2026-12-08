<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Service;
use App\Support\BusinessHours;

class PageController extends Controller
{
    public function home()
    {
        $currencies = Currency::active()->get();

        return view('pages.home', [
            'currencies' => $currencies->take(6),
            'currencyCount' => $currencies->count(),
            'showBuySell' => Currency::showsBuySell($currencies),
            'services' => Service::active()->take(4)->get(),
            'ratesUpdatedAt' => $currencies->max('updated_at'),
        ]);
    }

    public function rates()
    {
        $currencies = Currency::active()->get();

        return view('pages.rates', [
            'currencies' => $currencies,
            'showBuySell' => Currency::showsBuySell($currencies),
            'ratesUpdatedAt' => $currencies->max('updated_at'),
        ]);
    }

    public function services()
    {
        return view('pages.services', ['services' => Service::active()->get()]);
    }

    public function about()
    {
        return view('pages.about', ['services' => Service::active()->get()]);
    }

    public function location()
    {
        return view('pages.location', [
            'hours' => BusinessHours::rows(),
            'openStatus' => BusinessHours::status(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'hours' => BusinessHours::rows(),
            'openStatus' => BusinessHours::status(),
        ]);
    }
}
