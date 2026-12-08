<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'currencies' => Currency::active()->take(6)->get(),
            'services' => Service::active()->get(),
            'ratesUpdatedAt' => Currency::max('updated_at'),
        ]);
    }

    public function rates()
    {
        return view('pages.rates', [
            'currencies' => Currency::active()->get(),
            'ratesUpdatedAt' => Currency::max('updated_at'),
        ]);
    }

    public function services()
    {
        return view('pages.services', ['services' => Service::active()->get()]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
