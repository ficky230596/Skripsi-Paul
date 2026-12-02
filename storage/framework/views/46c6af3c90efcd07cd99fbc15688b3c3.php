 <?php $__env->startSection('title', 'Transaksi'); ?> <?php $__env->startSection('page-title', 'Barang Masuk/Keluar'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold">Barang Masuk/Keluar</h1>
            <p class="text-sm text-slate-500">Riwayat perubahan jumlah stok inventaris.</p>
        </div><a class="btn btn-primary" href="<?php echo e(route('transactions.create')); ?>"><i class="fa-solid fa-plus"></i>Catat
            Transaksi</a>
    </div>
    <div class="rounded-2xl bg-white shadow-sm">
        <div class="table-wrap">
            <table class="min-w-[700px] w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4">Jumlah</th>
                        <th class="p-4">Petugas</th>
                        <th class="p-4">Catatan</th>
                    </tr>
                </thead>
                <tbody><?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="p-4"><?php echo e($item->transaction_date->format('d/m/Y')); ?></td>
                        <td class="p-4 font-medium"><?php echo e($item->asset->name); ?></td>
                        <td class="p-4 capitalize"><?php echo e($item->type); ?></td>
                        <td class="p-4"><?php echo e($item->quantity); ?></td>
                        <td class="p-4"><?php echo e($item->user->name); ?></td>
                        <td class="p-4"><?php echo e($item->note ?: '-'); ?></td>
                </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">Belum ada transaksi.</td>
                    </tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-4"><?php echo e($transactions->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/transactions/index.blade.php ENDPATH**/ ?>