<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login | Inventaris SKB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="grid min-h-screen place-items-center bg-slate-100 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-7 shadow-xl sm:p-9">
        <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-2xl bg-blue-700 text-2xl text-white"><i
                class="fa-solid fa-boxes-stacked"></i></div>
        <h1 class="text-center text-2xl font-bold text-slate-900">Inventaris SPNF/SKB</h1>
        <p class="mb-7 mt-1 text-center text-sm text-slate-500">Silakan masuk ke akun Anda</p>
        <form method="POST" action="<?php echo e(route('login.store')); ?>" class="space-y-4"><?php echo csrf_field(); ?>
            <label class="block text-sm font-medium">Email<input name="email" type="email" value="<?php echo e(old('email')); ?>"
                    required autofocus class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-3"
                    placeholder="nama@skb.local"></label>
            <label class="block text-sm font-medium">Password<input name="password" type="password" required
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-3"
                    placeholder="Masukkan password"></label>
            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember"
                    value="1"> Ingat saya</label>
            <button class="w-full rounded-lg bg-blue-700 py-3 font-semibold text-white hover:bg-blue-800"><i
                    class="fa-solid fa-right-to-bracket mr-2"></i>Masuk</button>
        </form>
        <?php if($errors->any()): ?>
        <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700"><?php echo e($errors->first()); ?></div><?php endif; ?>
        <p class="mt-6 text-center text-xs text-slate-400">Sistem Pengelolaan Data Aset Inventaris</p>
    </div>
    <?php if(session('success')): ?>
    <script>Swal.fire({ icon: 'success', text: <?php echo json_encode(session('success'), 15, 512) ?> })</script><?php endif; ?>
</body>

</html><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/auth/login.blade.php ENDPATH**/ ?>