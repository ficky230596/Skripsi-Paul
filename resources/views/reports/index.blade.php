@extends('layouts.app') @section('title', 'Laporan') @section('page-title', 'Laporan Inventaris')
@section('content')
    <div class="mb-5 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Laporan Inventaris</h1>
            <p class="text-sm text-slate-500">Ringkasan aset dan aktivitas inventaris.</p>
        </div><button onclick="window.print()" class="btn btn-light"><i class="fa-solid fa-print"></i>Cetak</button>
    </div>
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-500">Jenis barang</div>
            <div class="text-2xl font-bold">{{ $assets->count() }}</div>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-500">Total unit tersedia</div>
            <div class="text-2xl font-bold">{{ $assets->sum('quantity') }}</div>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-500">Riwayat transaksi</div>
            <div class="text-2xl font-bold">{{ $transactions->count() }}</div>
        </div>
    </div>
    <div class="mb-6 rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 font-bold">Daftar Aset</h2>
        <div class="table-wrap">
            <table class="w-full min-w-[650px] text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-3 text-left">Kode</th>
                        <th class="p-3 text-left">Barang</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-left">Lokasi</th>
                        <th class="p-3 text-left">Jumlah</th>
                        <th class="p-3 text-left">Kondisi</th>
                    </tr>
                </thead>
                <tbody>@foreach($assets as $asset)
                    <tr class="border-t">
                        <td class="p-3">{{ $asset->code }}</td>
                        <td class="p-3">{{ $asset->name }}</td>
                        <td class="p-3">{{ $asset->category->name }}</td>
                        <td class="p-3">{{ $asset->location->name }}</td>
                        <td class="p-3">{{ $asset->quantity }} {{ $asset->unit }}</td>
                        <td class="p-3">{{ str_replace('_', ' ', $asset->condition) }}</td>
                </tr>@endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 font-bold">Riwayat Peminjaman</h2>
        <div class="table-wrap">
            <table class="w-full min-w-[650px] text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-3 text-left">Barang</th>
                        <th class="p-3 text-left">Pegawai</th>
                        <th class="p-3 text-left">Periode</th>
                        <th class="p-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>@foreach($loans as $loan)
                    <tr class="border-t">
                        <td class="p-3">{{ $loan->asset->name }}</td>
                        <td class="p-3">{{ $loan->borrower->name }}</td>
                        <td class="p-3">{{ $loan->loan_date->format('d/m/Y') }} - {{ $loan->due_date->format('d/m/Y') }}
                        </td>
                        <td class="p-3 capitalize">{{ $loan->status }}</td>
                </tr>@endforeach
                </tbody>
            </table>
        </div>
    </div>
    <style>
        @media print {

            aside,
            header,
            footer,
            button {
                display: none !important
            }

            .lg\\:pl-72 {
                padding: 0 !important
            }

            main {
                padding: 0 !important
            }
        }
    </style>
@endsection