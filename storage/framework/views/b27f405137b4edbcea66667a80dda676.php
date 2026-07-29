

<?php $__env->startSection('content'); ?>
    <?php
        $moduleFallback = asset(config('assets.fallbacks.pencatatan'));
        $moduleImage = filled(config('assets.images.pencatatan')) ? config('assets.images.pencatatan') : $moduleFallback;
    ?>

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Pencatatan</span>
            <h1>Pencatatan Barang</h1>
            <p>Kelola master barang, aktivitas stok masuk, stok keluar, barcode, clipboard inventory, dan histori mutasi gudang.</p>
        </div>
        <div class="module-visual">
            <img src="<?php echo e($moduleImage); ?>" alt="Ilustrasi pencatatan barang" onerror="this.onerror=null;this.src='<?php echo e($moduleFallback); ?>';">
        </div>
    </section>

    <section class="grid">
        <div class="panel">
            <h2>Tambah Barang</h2>
            <form method="post" action="<?php echo e(route('pencatatan.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <label>SKU <input name="sku" value="<?php echo e(old('sku')); ?>" required></label>
                    <label>Nama <input name="name" value="<?php echo e(old('name')); ?>" required></label>
                </div>
                <div class="row">
                    <label>Kategori <input name="category" value="<?php echo e(old('category')); ?>"></label>
                    <label>Satuan <input name="unit" value="<?php echo e(old('unit', 'pcs')); ?>" required></label>
                </div>
                <div class="row">
                    <label>Stok Awal <input type="number" min="0" name="stock" value="<?php echo e(old('stock', 0)); ?>" required></label>
                    <label>Minimum Stok <input type="number" min="0" name="minimum_stock" value="<?php echo e(old('minimum_stock', 5)); ?>" required></label>
                </div>
                <label>Lokasi <input name="location" value="<?php echo e(old('location')); ?>"></label>
                <button class="button primary" type="submit">Simpan Barang</button>
            </form>
        </div>

        <div class="panel">
            <h2>Daftar Barang</h2>
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Stok</th>
                        <th>Mutasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <strong><?php echo e($item->name); ?></strong><br>
                                <span class="muted"><?php echo e($item->sku); ?> / <?php echo e($item->category ?: '-'); ?> / <?php echo e($item->location ?: '-'); ?></span>
                            </td>
                            <td>
                                <span class="<?php echo e($item->isLowStock() ? 'danger' : ''); ?>"><?php echo e($item->stock); ?> <?php echo e($item->unit); ?></span><br>
                                <span class="muted">Min. <?php echo e($item->minimum_stock); ?></span>
                            </td>
                            <td>
                                <form class="inline" method="post" action="<?php echo e(route('pencatatan.movement', $item)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <select name="type" aria-label="Jenis mutasi">
                                        <option value="in">Masuk</option>
                                        <option value="out">Keluar</option>
                                    </select>
                                    <input type="number" min="1" name="quantity" value="1" aria-label="Jumlah">
                                    <input name="description" placeholder="Catatan" aria-label="Catatan">
                                    <button class="button" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3">Belum ada barang.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php echo e($items->links()); ?>

        </div>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Mutasi Terakhir</h2>
        <table>
            <thead><tr><th>Waktu</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Catatan</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($movement->created_at->format('d/m/Y H:i')); ?></td>
                        <td><?php echo e($movement->item->name); ?></td>
                        <td><span class="pill"><?php echo e($movement->type === 'in' ? 'Masuk' : 'Keluar'); ?></span></td>
                        <td><?php echo e($movement->quantity); ?></td>
                        <td><?php echo e($movement->description ?: '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5">Belum ada mutasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/pencatatan.blade.php ENDPATH**/ ?>