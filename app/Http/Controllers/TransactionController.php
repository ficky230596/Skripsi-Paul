<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = AssetTransaction::with(['asset', 'user'])->latest()->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.form', ['assets' => Asset::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'type' => ['required', Rule::in(['masuk', 'keluar'])],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data) {
            $asset = Asset::lockForUpdate()->findOrFail($data['asset_id']);
            if ($data['type'] === 'keluar' && $asset->quantity < $data['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Jumlah barang keluar melebihi stok yang tersedia.',
                ]);
            }
            $asset->quantity += $data['type'] === 'masuk' ? $data['quantity'] : -$data['quantity'];
            $asset->save();
            AssetTransaction::create($data + ['user_id' => auth()->id()]);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat.');
    }
}
