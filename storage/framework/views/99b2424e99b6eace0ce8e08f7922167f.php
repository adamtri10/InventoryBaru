

<?php $__env->startSection('content'); ?>
    <?php
        $moduleFallback = asset(config('assets.fallbacks.laporan'));
        $moduleImage = filled(config('assets.images.laporan')) ? config('assets.images.laporan') : $moduleFallback;
    ?>

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Analisis</span>
            <h1>Cetak Laporan</h1>
            <p>Ringkasan stok, dokumen laporan, grafik operasional, dan analisis data inventory untuk keputusan gudang.</p>
        </div>
        <div class="module-visual">
            <img src="<?php echo e($moduleImage); ?>" alt="Ilustrasi laporan inventory" onerror="this.onerror=null;this.src='<?php echo e($moduleFallback); ?>';">
        </div>
    </section>

    <div class="cards">
        <div class="card"><div class="metric"><?php echo e($totalItems); ?></div><div class="muted">Jenis barang</div></div>
        <div class="card"><div class="metric"><?php echo e($totalStock); ?></div><div class="muted">Total stok</div></div>
        <div class="card"><div class="metric <?php echo e($lowStockCount ? 'danger' : ''); ?>"><?php echo e($lowStockCount); ?></div><div class="muted">Stok menipis</div></div>
    </div>

    <div class="actions">
        <a class="button primary" href="<?php echo e(route('laporan.csv')); ?>">Unduh CSV</a>
        <button class="button" onclick="window.print()">Cetak</button>
    </div>

    <section class="panel">
        <h2>Laporan Stok</h2>
        <table>
            <thead><tr><th>SKU</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Lokasi</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($item->sku); ?></td>
                        <td><?php echo e($item->name); ?></td>
                        <td><?php echo e($item->category ?: '-'); ?></td>
                        <td class="<?php echo e($item->isLowStock() ? 'danger' : ''); ?>"><?php echo e($item->stock); ?> / min <?php echo e($item->minimum_stock); ?> <?php echo e($item->unit); ?></td>
                        <td><?php echo e($item->location ?: '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5">Belum ada barang untuk dilaporkan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Mutasi Terbaru</h2>
        <table>
            <thead><tr><th>Waktu</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Petugas</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($movement->created_at->format('d/m/Y H:i')); ?></td>
                        <td><?php echo e($movement->item->name); ?></td>
                        <td><?php echo e($movement->type === 'in' ? 'Masuk' : 'Keluar'); ?></td>
                        <td><?php echo e($movement->quantity); ?></td>
                        <td><?php echo e($movement->created_by ?: '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5">Belum ada mutasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/laporan.blade.php ENDPATH**/ ?>