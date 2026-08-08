<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Investments & crypto page — portfolio, allocation donut and the crypto
 * market table. State lives in the Alpine fin-invest store (window.FIN).
 * (mirrors fintech/react src/pages/app/InvestmentsPage.tsx)
 */
class AppInvestController extends Controller
{
    public function index(): View
    {
        return view('pages.app.invest', ['pageTitle' => 'Investimentos & Cripto']);
    }
}
