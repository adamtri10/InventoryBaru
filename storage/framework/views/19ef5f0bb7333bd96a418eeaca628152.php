

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Detail Barang</span>
            <h1><?php echo e($item->name); ?></h1>
            <p><?php echo e($item->sku); ?></p>
        </div>
        <div class="actions">
            <a class="button" href="<?php echo e(route('admin.barang.edit', $item)); ?>">Edit</a>
            <a class="button" href="<?php echo e(route('admin.barang.index')); ?>">Kembali</a>
        </div>
    </section>

    <section class="grid">
        <div class="panel">
            <?php if($item->image): ?>
                <img class="detail-image" src="<?php echo e($item->image); ?>" alt="<?php echo e($item->name); ?>">
            <?php else: ?>
                <div class="detail-image empty">Tidak ada gambar</div>
            <?php endif; ?>
        </div>
        <div class="panel">
            <div class="detail-list">
                <div class="detail-item"><div class="detail-label">Kategori</div><div class="detail-value"><?php echo e($item->category ?: '-'); ?></div></div>
                <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $item->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></div></div>
                <div class="detail-item"><div class="detail-label">Harga</div><div class="detail-value">Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></div></div>
                <div class="detail-item"><div class="detail-label">Stok</div><div class="detail-value"><?php echo e($item->stock); ?> <?php echo e($item->unit); ?></div></div>
                <div class="detail-item"><div class="detail-label">Berat</div><div class="detail-value"><?php echo e(number_format($item->weight, 0, ',', '.')); ?> gram</div></div>
                <div class="detail-item"><div class="detail-label">Dibuat</div><div class="detail-value"><?php echo e($item->created_at?->format('d/m/Y H:i')); ?></div></div>
            </div>
            <h2 style="margin-top:18px">Deskripsi</h2>
            <p><?php echo e($item->description ?: '-'); ?></p>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/barang/show.blade.php ENDPATH**/ ?>