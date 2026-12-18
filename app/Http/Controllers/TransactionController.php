<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Display the list of transactions with their users.
     */
    public function index(): View
    {
        $transactions = Transaction::with('user')->get();

        return view('transactions.index', [
            'transactions' => $transactions,
        ]);
    }
}
