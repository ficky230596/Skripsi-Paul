@extends('layouts.app') @section('title', 'Pengguna') @section('page-title', 'Manajemen Pengguna')
@section('content')
    <div class="mb-5 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Manajemen Pengguna</h1>
            <p class="text-sm text-slate-500">Atur akun dan hak akses aplikasi.</p>
        </div><a href="{{ route('users.create') }}" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i>Tambah
            Pengguna</a>
    </div>
    <div class="rounded-2xl bg-white shadow-sm">
        <div class="table-wrap">
            <table class="min-w-[650px] w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Hak Akses</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>@foreach($users as $user)
                    <tr class="border-t">
                        <td class="p-4 font-medium">{{ $user->name }}</td>
                        <td class="p-4">{{ $user->email }}</td>
                        <td class="p-4 capitalize">{{ $user->role }}</td>
                        <td class="p-4">
                            <div class="flex gap-3"><a class="text-blue-700" href="{{ route('users.edit', $user) }}">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                    data-confirm="Hapus akun {{ $user->name }}?">@csrf @method('DELETE')<button
                                        class="text-red-600">Hapus</button></form>
                            </div>
                        </td>
                </tr>@endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $users->links() }}</div>
    </div>
@endsection