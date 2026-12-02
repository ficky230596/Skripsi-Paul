@extends('layouts.app') @section('title', 'Form Pengguna') @section('page-title', 'Form Pengguna')
@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="mb-5 text-xl font-bold">{{ $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
        <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}"
            class="space-y-4">@csrf @if($user->exists) @method('PUT') @endif
            <label class="block text-sm font-medium">Nama<input name="name" value="{{ old('name', $user->name) }}"
                    class="field mt-1" required maxlength="120"></label>
            <label class="block text-sm font-medium">Email<input type="email" name="email"
                    value="{{ old('email', $user->email) }}" class="field mt-1" required></label>
            <label class="block text-sm font-medium">Hak Akses<select name="role" class="field mt-1"
                    required>@foreach(['admin' => 'Admin', 'petugas' => 'Petugas Inventaris', 'pimpinan' => 'Pimpinan', 'pegawai' => 'Pegawai Biasa'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role) == $value)>{{ $label }}</option>@endforeach
                </select></label>
            <label class="block text-sm font-medium">Password
                {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}<input type="password" name="password"
                    class="field mt-1" {{ $user->exists ? '' : 'required' }} minlength="8"></label>
            <label class="block text-sm font-medium">Konfirmasi Password<input type="password" name="password_confirmation"
                    class="field mt-1" {{ $user->exists ? '' : 'required' }} minlength="8"></label>
            <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('users.index') }}"
                    class="btn btn-light">Batal</a></div>
        </form>
    </div>
@endsection