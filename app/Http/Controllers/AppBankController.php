<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Banking pages: accounts & wallet, cards, transactions and the transfer
 * wizard. State lives in the Alpine fin-bank store (window.FIN); these just
 * render the views. (mirrors fintech/react src/pages/app)
 */
class AppBankController extends Controller
{
    public function accounts(): View
    {
        return view('pages.app.accounts', ['pageTitle' => 'Contas & Carteira']);
    }

    public function cards(): View
    {
        return view('pages.app.cards', ['pageTitle' => 'Cartões']);
    }

    public function transactions(): View
    {
        return view('pages.app.transactions', ['pageTitle' => 'Transações']);
    }

    public function transfer(): View
    {
        return view('pages.app.transfer', ['pageTitle' => 'Transferir & Pagar']);
    }
}
