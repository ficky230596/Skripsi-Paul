 <?php $__env->startSection('title', 'Pengguna'); ?> <?php $__env->startSection('page-title', 'Manajemen Pengguna'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-5 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Manajemen Pengguna</h1>
            <p class="text-sm text-slate-500">Atur akun dan hak akses aplikasi.</p>
        </div><a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i>Tambah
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
                <tbody><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t">
                        <td class="p-4 font-medium"><?php echo e($user->name); ?></td>
                        <td class="p-4"><?php echo e($user->email); ?></td>
                        <td class="p-4 capitalize"><?php echo e($user->role); ?></td>
                        <td class="p-4">
                            <div class="flex gap-3"><a class="text-blue-700" href="<?php echo e(route('users.edit', $user)); ?>">Edit</a>
                                <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>"
                                    data-confirm="Hapus akun <?php echo e($user->name); ?>?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button
                                        class="text-red-600">Hapus</button></form>
                            </div>
                        </td>
                </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="p-4"><?php echo e($users->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/users/index.blade.php ENDPATH**/ ?>