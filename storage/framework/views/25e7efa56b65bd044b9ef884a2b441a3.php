

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Admin</span>
            <h1>CRUD Barang</h1>
            <p>Kelola data produk, stok, status, harga, dan gambar Cloudinary.</p>
        </div>
        <a class="button primary" href="<?php echo e(route('admin.barang.create')); ?>">Tambah Barang</a>
    </section>

    <section class="panel">
        <form class="filter-form" method="get" action="<?php echo e(route('admin.barang.index')); ?>">
            <label>Search
                <input name="search" value="<?php echo e(request('search')); ?>" placeholder="Kode, nama, kategori">
            </label>
            <label>Status
                <select name="status">
                    <option value="">Semua</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <button class="button" type="submit">Filter</button>
        </form>

        <table style="margin-top:14px">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="table-product">
                                <?php if($item->image): ?>
                                    <img class="thumb" src="<?php echo e($item->image); ?>" alt="<?php echo e($item->name); ?>">
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo e($item->name); ?></strong><br>
                                    <span class="muted"><?php echo e($item->sku); ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?php echo e($item->category ?: '-'); ?></td>
                        <td>Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                        <td><?php echo e($item->stock); ?> <?php echo e($item->unit); ?></td>
                        <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?></td>
                        <td>
                            <div class="actions compact">
                                <a class="button" href="<?php echo e(route('admin.barang.show', $item)); ?>">Detail</a>
                                <a class="button" href="<?php echo e(route('admin.barang.edit', $item)); ?>">Edit</a>
                                <form class="inline" method="post" action="<?php echo e(route('admin.barang.destroy', $item)); ?>" onsubmit="return confirm('Hapus barang ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('delete'); ?>
                                    <button class="button" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6">Belum ada barang.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php echo e($items->links()); ?>

    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/barang/index.blade.php ENDPATH**/ ?>