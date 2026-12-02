<?php $__env->startSection('title', 'Dashboard'); ?> <?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Ringkasan Inventaris</h1>
        <p class="mt-1 text-sm text-slate-500">Informasi umum data aset dan aktivitas inventaris.</p>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php $__currentLoopData = [['Total jenis barang', $stats['assets'], 'fa-boxes-stacked', 'blue'], ['Total unit', $stats['quantity'], 'fa-cubes', 'violet'], ['Peminjaman aktif', $stats['loans'], 'fa-handshake', 'amber'], ['Jumlah transaksi', $stats['transactions'], 'fa-right-left', 'emerald']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500"><?php echo e($card[0]); ?></p>
                        <p class="mt-2 text-3xl font-bold text-slate-900"><?php echo e(number_format($card[1])); ?></p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-<?php echo e($card[3]); ?>-50 text-<?php echo e($card[3]); ?>-600"><i
                            class="fa-solid <?php echo e($card[2]); ?> text-xl"></i></div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold">Transaksi terbaru</h2>
            <div class="table-wrap">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="p-3">Barang</th>
                            <th class="p-3">Jenis</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody><?php $__empty_1 = true; $__currentLoopData = $latestTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b">
                            <td class="p-3 font-medium"><?php echo e($item->asset->name); ?></td>
                            <td class="p-3 capitalize"><?php echo e($item->type); ?></td>
                            <td class="p-3"><?php echo e($item->quantity); ?></td>
                            <td class="p-3"><?php echo e($item->transaction_date->format('d/m/Y')); ?></td>
                    </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                            <td colspan="4" class="p-4 text-center text-slate-400">Belum ada transaksi.</td>
                        </tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold">Peminjaman terbaru</h2>
            <div class="space-y-3"><?php $__empty_1 = true; $__currentLoopData = $latestLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                    <div>
                        <div class="font-medium"><?php echo e($loan->asset->name); ?></div>
                        <div class="text-xs text-slate-500"><?php echo e($loan->borrower->name); ?> · <?php echo e($loan->quantity); ?> unit</div>
                    </div><span
                        class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold capitalize text-blue-700"><?php echo e($loan->status); ?></span>
            </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-sm text-slate-400">Belum ada pengajuan peminjaman.</p><?php endif; ?>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/dashboard.blade.php ENDPATH**/ ?>