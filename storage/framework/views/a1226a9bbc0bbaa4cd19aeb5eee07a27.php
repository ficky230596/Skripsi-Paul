 <?php $__env->startSection('title', 'Peminjaman'); ?> <?php $__env->startSection('page-title', 'Peminjaman Barang'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold">Peminjaman Barang</h1>
            <p class="text-sm text-slate-500">Daftar permohonan, penyerahan, dan pengembalian barang.</p>
        </div><a class="btn btn-primary" href="<?php echo e(route('loans.create')); ?>"><i class="fa-solid fa-plus"></i>Ajukan
            Peminjaman</a>
    </div>
    <div class="rounded-2xl bg-white shadow-sm">
        <div class="table-wrap">
            <table class="min-w-[900px] w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Peminjam</th>
                        <th class="p-4">Jumlah</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-t">
                            <td class="p-4 font-medium"><?php echo e($loan->asset->name); ?></td>
                            <td class="p-4"><?php echo e($loan->borrower->name); ?></td>
                            <td class="p-4"><?php echo e($loan->quantity); ?></td>
                            <td class="p-4"><?php echo e($loan->loan_date->format('d/m/Y')); ?> – <?php echo e($loan->due_date->format('d/m/Y')); ?>

                            </td>
                            <td class="p-4"><span
                                    class="rounded-full bg-slate-100 px-3 py-1 text-xs capitalize"><?php echo e($loan->status); ?></span>
                            </td>
                            <td class="p-4">
                                <?php if(in_array(auth()->user()->role, ['admin', 'petugas'])): ?>
                                    <div class="flex flex-wrap gap-2">
                                        <?php if($loan->status === 'menunggu'): ?>
                                            <?php $__currentLoopData = ['approve' => 'Setujui', 'reject' => 'Tolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <form method="POST" action="<?php echo e(route('loans.' . $action, $loan)); ?>"><?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?><button class="text-blue-700 hover:underline"><?php echo e($label); ?></button>
                                            </form><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php elseif($loan->status === 'disetujui'): ?>
                                            <form method="POST" action="<?php echo e(route('loans.handover', $loan)); ?>"><?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?><button class="text-blue-700 hover:underline">Serahkan Barang</button>
                                            </form>
                                        <?php elseif($loan->status === 'dipinjam'): ?>
                                            <form method="POST" action="<?php echo e(route('loans.return', $loan)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button
                                        class="text-emerald-700 hover:underline">Catat Pengembalian</button></form><?php endif; ?>
                                </div><?php else: ?><span class="text-slate-400">—</span><?php endif; ?>
                            </td>
                    </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">Belum ada data peminjaman.</td>
                    </tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-4"><?php echo e($loans->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/loans/index.blade.php ENDPATH**/ ?>