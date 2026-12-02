@extends('layouts.app') @section('title', 'Peminjaman') @section('page-title', 'Peminjaman Barang')
@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold">Peminjaman Barang</h1>
            <p class="text-sm text-slate-500">Daftar permohonan, penyerahan, dan pengembalian barang.</p>
        </div><a class="btn btn-primary" href="{{ route('loans.create') }}"><i class="fa-solid fa-plus"></i>Ajukan
            Peminjaman</a>
    </div>
    <div class="rounded-2xl bg-white shadow-sm">
        <div class="table-wrap">
            <table class="min-w-[900px] w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Peminjam</th>
                        <th class="p-4">Jumlah</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr class="border-t">
                            <td class="p-4 font-medium">{{ $loan->asset->name }}</td>
                            <td class="p-4">{{ $loan->borrower->name }}</td>
                            <td class="p-4">{{ $loan->quantity }}</td>
                            <td class="p-4">{{ $loan->loan_date->format('d/m/Y') }} – {{ $loan->due_date->format('d/m/Y') }}
                            </td>
                            <td class="p-4"><span
                                    class="rounded-full bg-slate-100 px-3 py-1 text-xs capitalize">{{ $loan->status }}</span>
                            </td>
                            <td class="p-4">
                                @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                                    <div class="flex flex-wrap gap-2">
                                        @if($loan->status === 'menunggu')
                                            @foreach(['approve' => 'Setujui', 'reject' => 'Tolak'] as $action => $label)
                                                <form method="POST" action="{{ route('loans.' . $action, $loan) }}">@csrf
                                                    @method('PATCH')<button class="text-blue-700 hover:underline">{{ $label }}</button>
                                            </form>@endforeach
                                        @elseif($loan->status === 'disetujui')
                                            <form method="POST" action="{{ route('loans.handover', $loan) }}">@csrf
                                                @method('PATCH')<button class="text-blue-700 hover:underline">Serahkan Barang</button>
                                            </form>
                                        @elseif($loan->status === 'dipinjam')
                                            <form method="POST" action="{{ route('loans.return', $loan) }}">@csrf @method('PATCH')<button
                                        class="text-emerald-700 hover:underline">Catat Pengembalian</button></form>@endif
                                </div>@else<span class="text-slate-400">—</span>@endif
                            </td>
                    </tr>@empty<tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">Belum ada data peminjaman.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $loans->links() }}</div>
    </div>
@endsection