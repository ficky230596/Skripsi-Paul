 <?php $__env->startSection('title', 'Kategori'); ?> <?php $__env->startSection('page-title', 'Kategori Barang'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-5">
        <h1 class="text-2xl font-bold">Kategori Barang</h1>
        <p class="text-sm text-slate-500">Kelola kelompok atau jenis aset inventaris.</p>
    </div>
    <div class="mb-5 rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 font-semibold">Tambah Kategori</h2>
        <form method="POST" action="<?php echo e(route('categories.store')); ?>"
            class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_1fr_auto]"><?php echo csrf_field(); ?><input name="name" class="field"
                placeholder="Nama kategori" required maxlength="100"><input name="description" class="field"
                placeholder="Keterangan (opsional)"><button class="btn btn-primary">Tambah</button></form>
    </div>
    <div class="rounded-2xl bg-white shadow-sm">
        <div class="table-wrap">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Keterangan</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody><?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="p-4 font-medium"><?php echo e($category->name); ?></td>
                        <td class="p-4"><?php echo e($category->description ?: '-'); ?></td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-2"><button class="text-blue-700"
                                    onclick="editMaster('<?php echo e(route('categories.update', $category)); ?>',<?php echo \Illuminate\Support\Js::from($category->name)->toHtml() ?>,<?php echo \Illuminate\Support\Js::from($category->description)->toHtml() ?>)">Edit</button>
                                <form method="POST" action="<?php echo e(route('categories.destroy', $category)); ?>"
                                    data-confirm="Hapus kategori ini?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button
                                        class="text-red-600">Hapus</button></form>
                            </div>
                        </td>
                </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                        <td colspan="3" class="p-5 text-center text-slate-400">Belum ada kategori.</td>
                    </tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-4"><?php echo e($categories->links()); ?></div>
    </div>
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white p-5">
            <h2 class="mb-4 font-bold">Edit Kategori</h2>
            <form id="editForm" method="POST" class="space-y-3"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><input id="editName" name="name"
                    class="field" required><textarea id="editDescription" name="description" class="field"
                    placeholder="Keterangan"></textarea>
                <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><button type="button"
                        class="btn btn-light" onclick="closeEdit()">Batal</button></div>
            </form>
        </div>
    </div>
    <script>function editMaster(url, name, description) { let m = document.getElementById('editModal'); document.getElementById('editForm').action = url; document.getElementById('editName').value = name || ''; document.getElementById('editDescription').value = description || ''; m.classList.remove('hidden'); m.classList.add('flex') } function closeEdit() { let m = document.getElementById('editModal'); m.classList.add('hidden'); m.classList.remove('flex') }</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/master/categories.blade.php ENDPATH**/ ?>