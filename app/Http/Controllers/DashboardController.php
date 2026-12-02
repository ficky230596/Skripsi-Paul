<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetTransaction;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'assets' => Asset::count(),
            'quantity' => (int) Asset::sum('quantity'),
            'loans' => Loan::whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])->count(),
            'transactions' => AssetTransaction::count(),
        ];

        $latestTransactions = AssetTransaction::with(['asset', 'user'])->latest()->take(6)->get();
        $latestLoans = Loan::with(['asset', 'borrower'])->latest()->take(6)->get();

        return view('dashboard', compact('stats', 'latestTransactions', 'latestLoans'));
    }
}
