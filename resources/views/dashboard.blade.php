@extends('layouts.app')
@section('title', 'Dashboard') @section('page-title', 'Dashboard')
@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Ringkasan Inventaris</h1>
        <p class="mt-1 text-sm text-slate-500">Informasi umum data aset dan aktivitas inventaris.</p>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([['Total jenis barang', $stats['assets'], 'fa-boxes-stacked', 'blue'], ['Total unit', $stats['quantity'], 'fa-cubes', 'violet'], ['Peminjaman aktif', $stats['loans'], 'fa-handshake', 'amber'], ['Jumlah transaksi', $stats['transactions'], 'fa-right-left', 'emerald']] as $card)
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">{{ $card[0] }}</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($card[1]) }}</p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-{{ $card[3] }}-50 text-{{ $card[3] }}-600"><i
                            class="fa-solid {{ $card[2] }} text-xl"></i></div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold">Transaksi terbaru</h2>
            <div class="table-wrap">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="p-3">Barang</th>
                            <th class="p-3">Jenis</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($latestTransactions as $item)
                        <tr class="border-b">
                            <td class="p-3 font-medium">{{ $item->asset->name }}</td>
                            <td class="p-3 capitalize">{{ $item->type }}</td>
                            <td class="p-3">{{ $item->quantity }}</td>
                            <td class="p-3">{{ $item->transaction_date->format('d/m/Y') }}</td>
                    </tr>@empty<tr>
                            <td colspan="4" class="p-4 text-center text-slate-400">Belum ada transaksi.</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold">Peminjaman terbaru</h2>
            <div class="space-y-3">@forelse($latestLoans as $loan)
                <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                    <div>
                        <div class="font-medium">{{ $loan->asset->name }}</div>
                        <div class="text-xs text-slate-500">{{ $loan->borrower->name }} · {{ $loan->quantity }} unit</div>
                    </div><span
                        class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold capitalize text-blue-700">{{ $loan->status }}</span>
            </div>@empty<p class="text-sm text-slate-400">Belum ada pengajuan peminjaman.</p>@endforelse
            </div>
        </section>
    </div>
@endsection