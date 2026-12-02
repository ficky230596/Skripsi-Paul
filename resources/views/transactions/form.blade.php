@extends('layouts.app') @section('title', 'Catat Transaksi') @section('page-title', 'Catat Barang Masuk/Keluar')
@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="mb-5 text-xl font-bold">Form Transaksi Stok</h1>
        <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">@csrf
            <label class="block text-sm font-medium">Barang<select name="asset_id" class="field mt-1" required>
                    <option value="">Pilih barang</option>@foreach($assets as $asset)
                        <option value="{{ $asset->id }}">{{ $asset->code }} — {{ $asset->name }} (stok: {{ $asset->quantity }})
                    </option>@endforeach
                </select></label>
            <label class="block text-sm font-medium">Jenis transaksi<select name="type" class="field mt-1" required>
                    <option value="masuk">Barang Masuk</option>
                    <option value="keluar">Barang Keluar</option>
                </select></label>
            <label class="block text-sm font-medium">Jumlah<input type="number" name="quantity" min="1" class="field mt-1"
                    required></label>
            <label class="block text-sm font-medium">Tanggal<input type="date" name="transaction_date"
                    value="{{ date('Y-m-d') }}" class="field mt-1" required></label>
            <label class="block text-sm font-medium">Catatan<textarea name="note" rows="3"
                    class="field mt-1"></textarea></label>
            <div class="flex gap-2"><button class="btn btn-primary">Simpan Transaksi</button><a class="btn btn-light"
                    href="{{ route('transactions.index') }}">Batal</a></div>
        </form>
    </div>
@endsection