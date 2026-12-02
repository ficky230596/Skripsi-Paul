@extends('layouts.app') @section('title', 'Transaksi') @section('page-title', 'Barang Masuk/Keluar')
@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold">Barang Masuk/Keluar</h1>
            <p class="text-sm text-slate-500">Riwayat perubahan jumlah stok inventaris.</p>
        </div><a class="btn btn-primary" href="{{ route('transactions.create') }}"><i class="fa-solid fa-plus"></i>Catat
            Transaksi</a>
    </div>
    <div class="rounded-2xl bg-white shadow-sm">
        <div class="table-wrap">
            <table class="min-w-[700px] w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4">Jumlah</th>
                        <th class="p-4">Petugas</th>
                        <th class="p-4">Catatan</th>
                    </tr>
                </thead>
                <tbody>@forelse($transactions as $item)
                    <tr class="border-t">
                        <td class="p-4">{{ $item->transaction_date->format('d/m/Y') }}</td>
                        <td class="p-4 font-medium">{{ $item->asset->name }}</td>
                        <td class="p-4 capitalize">{{ $item->type }}</td>
                        <td class="p-4">{{ $item->quantity }}</td>
                        <td class="p-4">{{ $item->user->name }}</td>
                        <td class="p-4">{{ $item->note ?: '-' }}</td>
                </tr>@empty<tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">Belum ada transaksi.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $transactions->links() }}</div>
    </div>
@endsection