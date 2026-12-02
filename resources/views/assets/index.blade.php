@extends('layouts.app')
@section('title', 'Data Inventaris') @section('page-title', 'Data Inventaris')
@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold">Data Inventaris</h1>
            <p class="text-sm text-slate-500">Pencarian menggunakan algoritma Linear Search.</p>
        </div>
        @if(in_array(auth()->user()->role, ['admin', 'petugas']))<a href="{{ route('assets.create') }}"
        class="btn btn-primary"><i class="fa-solid fa-plus"></i>Tambah Barang</a>@endif
    </div>
    <div class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('assets.index') }}" class="flex flex-col gap-2 sm:flex-row">
            <div class="relative flex-1"><i
                    class="fa-solid fa-magnifying-glass absolute left-3 top-3.5 text-slate-400"></i><input
                    class="field pl-10" name="q" value="{{ $keyword }}"
                    placeholder="Cari kode, nama, kategori, lokasi, kondisi..."></div><button class="btn btn-primary"><i
                    class="fa-solid fa-search"></i>Cari dengan Linear Search</button><a href="{{ route('assets.index') }}"
                class="btn btn-light">Reset</a>
        </form>
        <p class="mt-2 text-xs text-slate-500">Ditemukan {{ $assets->count() }} data yang cocok.</p>
    </div>
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
        <div class="table-wrap">
            <table class="min-w-[850px] w-full text-left text-sm">
                <thead class="sticky top-0 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Barang</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Lokasi</th>
                        <th class="p-4">Jumlah</th>
                        <th class="p-4">Kondisi</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                        <tr class="border-t hover:bg-slate-50">
                            <td class="p-4 font-semibold">{{ $asset->code }}</td>
                            <td class="p-4">{{ $asset->name }}</td>
                            <td class="p-4">{{ $asset->category->name }}</td>
                            <td class="p-4">{{ $asset->location->name }}</td>
                            <td class="p-4">{{ $asset->quantity }} {{ $asset->unit }}</td>
                            <td class="p-4"><span
                                    class="rounded-full bg-slate-100 px-2.5 py-1 text-xs capitalize">{{ str_replace('_', ' ', $asset->condition) }}</span>
                            </td>
                            <td class="p-4">@if(in_array(auth()->user()->role, ['admin', 'petugas']))
                                <div class="flex gap-2"><a class="text-blue-700 hover:underline"
                                        href="{{ route('assets.edit', $asset) }}">Edit</a>
                                    <form method="POST" action="{{ route('assets.destroy', $asset) }}"
                                        data-confirm="Hapus data barang {{ $asset->name }}?">@csrf @method('DELETE')<button
                                            class="text-red-600 hover:underline">Hapus</button></form>
                            </div>@else<span class="text-slate-400">—</span>@endif
                            </td>
                        </tr>
                    @empty<tr>
                        <td colspan="7" class="p-8 text-center text-slate-400">Data inventaris belum tersedia atau tidak
                            ditemukan.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection