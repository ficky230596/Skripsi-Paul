<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetTransaction;
use App\Models\Loan;

class ReportController extends Controller
{
    public function index()
    {
        $assets = Asset::with(['category', 'location'])->orderBy('name')->get();
        $transactions = AssetTransaction::with(['asset', 'user'])->latest()->get();
        $loans = Loan::with(['asset', 'borrower', 'approver'])->latest()->get();
        return view('reports.index', compact('assets', 'transactions', 'loans'));
    }
}
