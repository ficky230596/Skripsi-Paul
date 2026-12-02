 <?php $__env->startSection('title', 'Catat Transaksi'); ?> <?php $__env->startSection('page-title', 'Catat Barang Masuk/Keluar'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="mb-5 text-xl font-bold">Form Transaksi Stok</h1>
        <form method="POST" action="<?php echo e(route('transactions.store')); ?>" class="space-y-4"><?php echo csrf_field(); ?>
            <label class="block text-sm font-medium">Barang<select name="asset_id" class="field mt-1" required>
                    <option value="">Pilih barang</option><?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($asset->id); ?>"><?php echo e($asset->code); ?> — <?php echo e($asset->name); ?> (stok: <?php echo e($asset->quantity); ?>)
                    </option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select></label>
            <label class="block text-sm font-medium">Jenis transaksi<select name="type" class="field mt-1" required>
                    <option value="masuk">Barang Masuk</option>
                    <option value="keluar">Barang Keluar</option>
                </select></label>
            <label class="block text-sm font-medium">Jumlah<input type="number" name="quantity" min="1" class="field mt-1"
                    required></label>
            <label class="block text-sm font-medium">Tanggal<input type="date" name="transaction_date"
                    value="<?php echo e(date('Y-m-d')); ?>" class="field mt-1" required></label>
            <label class="block text-sm font-medium">Catatan<textarea name="note" rows="3"
                    class="field mt-1"></textarea></label>
            <div class="flex gap-2"><button class="btn btn-primary">Simpan Transaksi</button><a class="btn btn-light"
                    href="<?php echo e(route('transactions.index')); ?>">Batal</a></div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/transactions/form.blade.php ENDPATH**/ ?>