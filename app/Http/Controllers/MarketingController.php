<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Public marketing site (mirrors fintech/react src/pages/public): landing,
 * features, pricing, about, contact.
 */
class MarketingController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function features(): View
    {
        return view('pages.features', ['pageTitle' => 'Recursos']);
    }

    public function pricing(): View
    {
        return view('pages.pricing', ['pageTitle' => 'Planos']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
