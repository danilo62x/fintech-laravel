<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated banking area — dashboard + settings. Account/card/transaction
 * pages live in AppBankController, investments in AppInvestController.
 * (mirrors fintech/react src/pages/app)
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Início']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
