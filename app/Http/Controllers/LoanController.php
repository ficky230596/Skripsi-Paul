<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LoanController extends Controller
{
    public function index()
    {
        $query = Loan::with(['asset', 'borrower', 'approver'])->latest();
        if (auth()->user()->role === 'pegawai') $query->where('user_id', auth()->id());
        $loans = $query->paginate(15);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        return view('loans.form', ['assets' => Asset::where('quantity', '>', 0)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string', 'max:500'],
            'loan_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loan_date'],
        ]);
        $asset = Asset::findOrFail($data['asset_id']);
        if ($data['quantity'] > $asset->quantity) {
            return back()->withErrors(['quantity' => 'Jumlah permintaan melebihi stok tersedia.'])->withInput();
        }
        Loan::create($data + ['user_id' => auth()->id(), 'status' => 'menunggu']);
        return redirect()->route('loans.index')->with('success', 'Permohonan peminjaman dikirim.');
    }

    public function approve(Loan $loan)
    {
        abort_unless($loan->status === 'menunggu', 422, 'Permohonan tidak dalam status menunggu.');
        $loan->update(['status' => 'disetujui', 'approved_by' => auth()->id()]);
        return back()->with('success', 'Peminjaman disetujui. Stok akan dikurangi saat barang diserahkan.');
    }

    public function handover(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);
            abort_unless($loan->status === 'disetujui', 422);
            $asset = Asset::lockForUpdate()->findOrFail($loan->asset_id);
            if ($asset->quantity < $loan->quantity) {
                throw \Illuminate\Validation\ValidationException::withMessages(['quantity' => 'Stok tidak mencukupi saat penyerahan.']);
            }
            $asset->decrement('quantity', $loan->quantity);
            $loan->update(['status' => 'dipinjam']);
        });
        return back()->with('success', 'Barang telah diserahkan dan stok diperbarui.');
    }

    public function returnItem(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);
            abort_unless($loan->status === 'dipinjam', 422);
            Asset::whereKey($loan->asset_id)->increment('quantity', $loan->quantity);
            $loan->update(['status' => 'dikembalikan', 'returned_at' => now()]);
        });
        return back()->with('success', 'Pengembalian dicatat dan stok dikembalikan.');
    }

    public function reject(Loan $loan)
    {
        abort_unless($loan->status === 'menunggu', 422);
        $loan->update(['status' => 'ditolak', 'approved_by' => auth()->id()]);
        return back()->with('success', 'Permohonan ditolak.');
    }
}
