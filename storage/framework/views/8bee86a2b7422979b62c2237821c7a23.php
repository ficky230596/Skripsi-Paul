 <?php $__env->startSection('title', 'Form Pengguna'); ?> <?php $__env->startSection('page-title', 'Form Pengguna'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="mb-5 text-xl font-bold"><?php echo e($user->exists ? 'Edit Pengguna' : 'Tambah Pengguna'); ?></h1>
        <form method="POST" action="<?php echo e($user->exists ? route('users.update', $user) : route('users.store')); ?>"
            class="space-y-4"><?php echo csrf_field(); ?> <?php if($user->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
            <label class="block text-sm font-medium">Nama<input name="name" value="<?php echo e(old('name', $user->name)); ?>"
                    class="field mt-1" required maxlength="120"></label>
            <label class="block text-sm font-medium">Email<input type="email" name="email"
                    value="<?php echo e(old('email', $user->email)); ?>" class="field mt-1" required></label>
            <label class="block text-sm font-medium">Hak Akses<select name="role" class="field mt-1"
                    required><?php $__currentLoopData = ['admin' => 'Admin', 'petugas' => 'Petugas Inventaris', 'pimpinan' => 'Pimpinan', 'pegawai' => 'Pegawai Biasa']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if(old('role', $user->role) == $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select></label>
            <label class="block text-sm font-medium">Password
                <?php echo e($user->exists ? '(kosongkan jika tidak diubah)' : ''); ?><input type="password" name="password"
                    class="field mt-1" <?php echo e($user->exists ? '' : 'required'); ?> minlength="8"></label>
            <label class="block text-sm font-medium">Konfirmasi Password<input type="password" name="password_confirmation"
                    class="field mt-1" <?php echo e($user->exists ? '' : 'required'); ?> minlength="8"></label>
            <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="<?php echo e(route('users.index')); ?>"
                    class="btn btn-light">Batal</a></div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/users/form.blade.php ENDPATH**/ ?>