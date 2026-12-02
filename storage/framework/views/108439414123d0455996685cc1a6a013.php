 <?php $__env->startSection('title', 'Ajukan Peminjaman'); ?> <?php $__env->startSection('page-title', 'Ajukan Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="mb-5 text-xl font-bold">Form Pengajuan Peminjaman</h1>
        <form method="POST" action="<?php echo e(route('loans.store')); ?>" class="space-y-4"><?php echo csrf_field(); ?>
            <label class="block text-sm font-medium">Barang<select name="asset_id" class="field mt-1" required>
                    <option value="">Pilih barang</option><?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($asset->id); ?>"><?php echo e($asset->name); ?> — stok <?php echo e($asset->quantity); ?> <?php echo e($asset->unit); ?>

                    </option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select></label>
            <label class="block text-sm font-medium">Jumlah<input type="number" name="quantity" min="1" class="field mt-1"
                    required></label>
            <label class="block text-sm font-medium">Keperluan<textarea name="purpose" rows="3" class="field mt-1" required
                    maxlength="500"></textarea></label>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2"><label class="block text-sm font-medium">Tanggal pinjam<input
                        type="date" name="loan_date" value="<?php echo e(date('Y-m-d')); ?>" class="field mt-1" required></label><label
                    class="block text-sm font-medium">Rencana kembali<input type="date" name="due_date"
                        value="<?php echo e(date('Y-m-d', strtotime('+7 days'))); ?>" class="field mt-1" required></label></div>
            <p class="text-xs text-slate-500">Permohonan akan berstatus menunggu sampai diproses petugas inventaris.</p>
            <div class="flex gap-2"><button class="btn btn-primary">Kirim Pengajuan</button><a
                    href="<?php echo e(route('loans.index')); ?>" class="btn btn-light">Batal</a></div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/loans/form.blade.php ENDPATH**/ ?>