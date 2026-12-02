<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Inventaris SKB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        [x-cloak] {
            display: none !important
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .7rem .85rem;
            border-radius: .75rem;
            color: #cbd5e1
        }

        .nav-link:hover,
        .nav-link.active {
            background: #1e3a5f;
            color: white
        }

        .field {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: .65rem;
            padding: .65rem .8rem;
            outline: none
        }

        .field:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #2563eb20
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .65rem 1rem;
            border-radius: .65rem;
            font-weight: 600
        }

        .btn-primary {
            background: #1d4ed8;
            color: white
        }

        .btn-primary:hover {
            background: #1e40af
        }

        .btn-light {
            background: #e2e8f0;
            color: #0f172a
        }

        .btn-danger {
            background: #dc2626;
            color: white
        }

        .table-wrap {
            overflow-x: auto
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen">
        <div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-slate-950/50 lg:hidden"></div>
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-slate-900 p-5 transition-transform duration-200 lg:translate-x-0">
            <div class="mb-8 flex items-center gap-3 px-2">
                <div class="grid h-11 w-11 place-items-center rounded-xl bg-blue-600 text-white"><i
                        class="fa-solid fa-boxes-stacked text-xl"></i></div>
                <div>
                    <div class="font-bold text-white">Inventaris SKB</div>
                    <div class="text-xs text-slate-400">SPNF / SKB Tondano</div>
                </div>
            </div>
            <div class="mb-2 px-3 text-xs font-bold uppercase tracking-wider text-slate-500">Menu utama</div>
            <nav class="space-y-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge w-5"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('assets.*') ? 'active' : '' }}"
                    href="{{ route('assets.index') }}"><i class="fa-solid fa-box w-5"></i>Data Inventaris</a>
                @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                        href="{{ route('categories.index') }}"><i class="fa-solid fa-tags w-5"></i>Kategori Barang</a>
                    <a class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}"
                        href="{{ route('locations.index') }}"><i class="fa-solid fa-location-dot w-5"></i>Lokasi Barang</a>
                    <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}"
                        href="{{ route('transactions.index') }}"><i class="fa-solid fa-right-left w-5"></i>Barang
                        Masuk/Keluar</a>
                @endif
                <a class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}"
                    href="{{ route('loans.index') }}"><i class="fa-solid fa-handshake w-5"></i>Peminjaman</a>
                @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                        href="{{ route('reports.index') }}"><i class="fa-solid fa-chart-column w-5"></i>Laporan</a>
                @endif
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                        href="{{ route('users.index') }}"><i class="fa-solid fa-users w-5"></i>Pengguna</a>
                @endif
            </nav>
            <div class="mt-auto rounded-xl bg-slate-800 p-3">
                <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                <div class="mb-3 text-xs capitalize text-slate-400">{{ auth()->user()->role }}</div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button
                        class="w-full rounded-lg bg-slate-700 px-3 py-2 text-left text-sm text-white hover:bg-slate-600"><i
                            class="fa-solid fa-arrow-right-from-bracket mr-2"></i>Keluar</button></form>
            </div>
        </aside>

        <div class="lg:pl-72">
            <header
                class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button id="hamburger" aria-label="Buka menu"
                        class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden"><i
                            class="fa-solid fa-bars text-xl"></i></button>
                    <div>
                        <div class="font-semibold">@yield('page-title', 'Dashboard')</div>
                        <div class="hidden text-xs text-slate-500 sm:block">Sistem Pengelolaan Data Aset Inventaris
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-semibold">{{ auth()->user()->name }}</div>
                    <div class="text-xs capitalize text-slate-500">{{ auth()->user()->role }}</div>
                </div>
            </header>
            <main class="p-4 sm:p-6">
                @yield('content')
            </main>
            <footer class="px-6 pb-6 text-center text-xs text-slate-400">© {{ date('Y') }} Sistem Inventaris SPNF/SKB
                Tondano</footer>
        </div>
    </div>
    <script>
        const sidebar = document.getElementById('sidebar'), overlay = document.getElementById('sidebarOverlay'), hamburger = document.getElementById('hamburger');
        function openMenu() { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden') }
        function closeMenu() { sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden') }
        hamburger?.addEventListener('click', openMenu); overlay?.addEventListener('click', closeMenu);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu() });
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('success')), timer: 2200, showConfirmButton: false });
        @endif
        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')) });
        @endif
        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Periksa kembali data', html: @json(implode('<br>', $errors->all())) });
        @endif
        document.querySelectorAll('[data-confirm]').forEach(form => form.addEventListener('submit', async e => {
            e.preventDefault(); const result = await Swal.fire({ icon: 'warning', title: 'Konfirmasi tindakan', text: form.dataset.confirm, showCancelButton: true, confirmButtonText: 'Ya, lanjutkan', cancelButtonText: 'Batal', confirmButtonColor: '#dc2626' });
            if (result.isConfirmed) form.submit();
        }));
    </script>
</body>

</html>