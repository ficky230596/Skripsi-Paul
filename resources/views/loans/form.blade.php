@extends('layouts.app') @section('title', 'Ajukan Peminjaman') @section('page-title', 'Ajukan Peminjaman')
@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="mb-5 text-xl font-bold">Form Pengajuan Peminjaman</h1>
        <form method="POST" action="{{ route('loans.store') }}" class="space-y-4">@csrf
            <label class="block text-sm font-medium">Barang<select name="asset_id" class="field mt-1" required>
                    <option value="">Pilih barang</option>@foreach($assets as $asset)
                        <option value="{{ $asset->id }}">{{ $asset->name }} — stok {{ $asset->quantity }} {{ $asset->unit }}
                    </option>@endforeach
                </select></label>
            <label class="block text-sm font-medium">Jumlah<input type="number" name="quantity" min="1" class="field mt-1"
                    required></label>
            <label class="block text-sm font-medium">Keperluan<textarea name="purpose" rows="3" class="field mt-1" required
                    maxlength="500"></textarea></label>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2"><label class="block text-sm font-medium">Tanggal pinjam<input
                        type="date" name="loan_date" value="{{ date('Y-m-d') }}" class="field mt-1" required></label><label
                    class="block text-sm font-medium">Rencana kembali<input type="date" name="due_date"
                        value="{{ date('Y-m-d', strtotime('+7 days')) }}" class="field mt-1" required></label></div>
            <p class="text-xs text-slate-500">Permohonan akan berstatus menunggu sampai diproses petugas inventaris.</p>
            <div class="flex gap-2"><button class="btn btn-primary">Kirim Pengajuan</button><a
                    href="{{ route('loans.index') }}" class="btn btn-light">Batal</a></div>
        </form>
    </div>
@endsection