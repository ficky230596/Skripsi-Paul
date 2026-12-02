@extends('layouts.app')
@section('title', $asset->exists ? 'Edit Barang' : 'Tambah Barang') @section('page-title', 'Form Inventaris')
@section('content')
<div class="mx-auto max-w-4xl rounded-2xl bg-white p-5 shadow-sm sm:p-7">
    <div class="mb-6">
        <h1 class="text-xl font-bold">{{ $asset->exists ? 'Edit Data Barang' : 'Tambah Data Barang' }}</h1>
        <p class="text-sm text-slate-500">Lengkapi informasi aset inventaris.</p>
    </div>
    <form method="POST" action="{{ $asset->exists ? route('assets.update', $asset) : route('assets.store') }}"
        class="grid grid-cols-1 gap-4 md:grid-cols-2">@csrf @if($asset->exists) @method('PUT') @endif
        @php($fields = [['code', 'Kode Barang', 'text'], ['name', 'Nama Barang', 'text'], ['quantity', 'Jumlah', 'number'], ['unit', 'Satuan', 'text'], ['acquisition_date', 'Tanggal Perolehan', 'date'], ['source', 'Sumber Perolehan', 'text']])
        @foreach($fields as [$name, $label, $type])<label class="text-sm font-medium">{{ $label }}<input
        class="field mt-1" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $asset->$name) }}" {{ in_array($name, ['code', 'name', 'quantity', 'unit']) ? 'required' : '' }}></label>@endforeach
        <label class="text-sm font-medium">Kategori<select class="field mt-1" name="category_id" required>
                <option value="">Pilih kategori</option>@foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $asset->category_id) == $category->id)>
                {{ $category->name }}</option>@endforeach
            </select></label>
        <label class="text-sm font-medium">Lokasi<select class="field mt-1" name="location_id" required>
                <option value="">Pilih lokasi</option>@foreach($locations as $location)
                    <option value="{{ $location->id }}" @selected(old('location_id', $asset->location_id) == $location->id)>
                {{ $location->name }}</option>@endforeach
            </select></label>
        <label class="text-sm font-medium">Kondisi<select class="field mt-1" name="condition"
                required>@foreach(['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('condition', $asset->condition ?? 'baik') == $value)>
                {{ $label }}</option>@endforeach
            </select></label>
        <label class="text-sm font-medium md:col-span-2">Keterangan<textarea class="field mt-1" rows="3"
                name="description">{{ old('description', $asset->description) }}</textarea></label>
        <div class="flex flex-wrap gap-2 md:col-span-2"><button class="btn btn-primary"><i
                    class="fa-solid fa-floppy-disk"></i>Simpan</button><a href="{{ route('assets.index') }}"
                class="btn btn-light">Batal</a></div>
    </form>
</div>
@endsection