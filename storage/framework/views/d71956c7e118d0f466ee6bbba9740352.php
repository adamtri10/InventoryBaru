

<?php $__env->startSection('content'); ?>
    <?php
        $badge = [
            'Menunggu Persetujuan' => 'bg-warning',
            'Disetujui' => 'bg-primary',
            'Ditolak' => 'bg-danger',
            'Selesai' => 'bg-success',
        ];
        $moduleFallback = asset(config('assets.fallbacks.barang_keluar'));
        $moduleImage = filled(config('assets.images.barang_keluar')) ? config('assets.images.barang_keluar') : $moduleFallback;
    ?>

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Barang Keluar</span>
            <h1>Monitoring Barang Keluar</h1>
            <p>Buat permintaan barang keluar, kelola persetujuan, dan kurangi stok saat barang benar-benar keluar.</p>
        </div>
        <div class="module-visual">
            <img src="<?php echo e($moduleImage); ?>" alt="Monitoring status barang keluar" onerror="this.onerror=null;this.src='<?php echo e($moduleFallback); ?>';">
        </div>
    </section>

    <section class="panel" style="margin-bottom:18px">
            <h2>Tambah Barang Keluar</h2>
            <form method="post" action="<?php echo e(route('barang-keluar.store')); ?>">
                <?php echo csrf_field(); ?>
                <label>Barang
                    <select name="item_id" required>
                        <option value="">Pilih barang</option>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($item->id); ?>" <?php if(old('item_id') == $item->id): echo 'selected'; endif; ?>>
                                <?php echo e($item->name); ?> (<?php echo e($item->sku); ?>) - stok <?php echo e($item->stock); ?> <?php echo e($item->unit); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <div class="row">
                    <label>Jumlah <input type="number" min="1" name="quantity" value="<?php echo e(old('quantity', 1)); ?>" required></label>
                    <label>Pemohon <input name="requester" value="<?php echo e(old('requester')); ?>"></label>
                </div>
                <label>Catatan <textarea name="description"><?php echo e(old('description')); ?></textarea></label>
                <button class="button primary" type="submit">Simpan Barang Keluar</button>
            </form>
    </section>

    <section class="panel">
        <div class="toolbar">
            <h2>Daftar Barang Keluar</h2>
            <form class="filter-form" method="get" action="<?php echo e(route('barang-keluar.index')); ?>">
                <label>Status
                    <select name="status">
                        <option value="">Semua Status</option>
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php if($selectedStatus === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <button class="button" type="submit">Filter</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Pemohon</th>
                    <th>Status</th>
                    <th>Status Berubah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $barangKeluar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($row->created_at->format('d/m/Y H:i')); ?></td>
                        <td>
                            <strong><?php echo e($row->item->name); ?></strong><br>
                            <span class="muted"><?php echo e($row->item->sku); ?> / stok <?php echo e($row->item->stock); ?> <?php echo e($row->item->unit); ?></span>
                        </td>
                        <td><?php echo e($row->quantity); ?> <?php echo e($row->item->unit); ?></td>
                        <td>
                            <?php echo e($row->requester ?: '-'); ?>

                            <?php if($row->order): ?>
                                <br><span class="muted"><?php echo e($row->order->invoice_number); ?></span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge <?php echo e($badge[$row->status] ?? 'bg-primary'); ?>"><?php echo e($row->status); ?></span></td>
                        <td><?php echo e($row->status_changed_at?->format('d/m/Y H:i') ?: '-'); ?></td>
                        <td>
                            <form class="inline" method="post" action="<?php echo e(route('barang-keluar.status', $row)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('patch'); ?>
                                <select name="status" aria-label="Ubah status">
                                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($status); ?>" <?php if($row->status === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <button class="button" type="submit">Ubah</button>
                                <a class="button" href="<?php echo e(route('barang-keluar.show', $row)); ?>">Detail</a>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7">Belum ada transaksi barang keluar.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php echo e($barangKeluar->links()); ?>

    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/barang-keluar/index.blade.php ENDPATH**/ ?>