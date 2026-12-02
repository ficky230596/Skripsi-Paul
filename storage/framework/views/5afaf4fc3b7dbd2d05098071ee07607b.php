<?php $__env->startSection('title', $asset->exists ? 'Edit Barang' : 'Tambah Barang'); ?> <?php $__env->startSection('page-title', 'Form Inventaris'); ?>
<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-4xl rounded-2xl bg-white p-5 shadow-sm sm:p-7">
    <div class="mb-6">
        <h1 class="text-xl font-bold"><?php echo e($asset->exists ? 'Edit Data Barang' : 'Tambah Data Barang'); ?></h1>
        <p class="text-sm text-slate-500">Lengkapi informasi aset inventaris.</p>
    </div>
    <form method="POST" action="<?php echo e($asset->exists ? route('assets.update', $asset) : route('assets.store')); ?>"
        class="grid grid-cols-1 gap-4 md:grid-cols-2"><?php echo csrf_field(); ?> <?php if($asset->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <?php ($fields = [['code', 'Kode Barang', 'text'], ['name', 'Nama Barang', 'text'], ['quantity', 'Jumlah', 'number'], ['unit', 'Satuan', 'text'], ['acquisition_date', 'Tanggal Perolehan', 'date'], ['source', 'Sumber Perolehan', 'text']]); ?>
        <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name, $label, $type]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label class="text-sm font-medium"><?php echo e($label); ?><input
        class="field mt-1" type="<?php echo e($type); ?>" name="<?php echo e($name); ?>" value="<?php echo e(old($name, $asset->$name)); ?>" <?php echo e(in_array($name, ['code', 'name', 'quantity', 'unit']) ? 'required' : ''); ?>></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <label class="text-sm font-medium">Kategori<select class="field mt-1" name="category_id" required>
                <option value="">Pilih kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $asset->category_id) == $category->id): echo 'selected'; endif; ?>>
                <?php echo e($category->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select></label>
        <label class="text-sm font-medium">Lokasi<select class="field mt-1" name="location_id" required>
                <option value="">Pilih lokasi</option><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($location->id); ?>" <?php if(old('location_id', $asset->location_id) == $location->id): echo 'selected'; endif; ?>>
                <?php echo e($location->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select></label>
        <label class="text-sm font-medium">Kondisi<select class="field mt-1" name="condition"
                required><?php $__currentLoopData = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if(old('condition', $asset->condition ?? 'baik') == $value): echo 'selected'; endif; ?>>
                <?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select></label>
        <label class="text-sm font-medium md:col-span-2">Keterangan<textarea class="field mt-1" rows="3"
                name="description"><?php echo e(old('description', $asset->description)); ?></textarea></label>
        <div class="flex flex-wrap gap-2 md:col-span-2"><button class="btn btn-primary"><i
                    class="fa-solid fa-floppy-disk"></i>Simpan</button><a href="<?php echo e(route('assets.index')); ?>"
                class="btn btn-light">Batal</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\titip\Ka Paul\Projeck\Chatgpt\Inventaris_SKB_Laravel_Lengkap\resources\views/assets/form.blade.php ENDPATH**/ ?>