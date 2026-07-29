

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Detail Produk</span>
            <h1><?php echo e($item->name); ?></h1>
            <p><?php echo e($item->sku); ?></p>
        </div>
        <a class="button" href="<?php echo e(route('customer.products.index')); ?>">Kembali</a>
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
                <div class="detail-item"><div class="detail-label">Harga</div><div class="detail-value">Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></div></div>
                <div class="detail-item"><div class="detail-label">Stok</div><div class="detail-value"><?php echo e($item->stock); ?> <?php echo e($item->unit); ?></div></div>
                <div class="detail-item"><div class="detail-label">Berat</div><div class="detail-value"><?php echo e(number_format($item->weight, 0, ',', '.')); ?> gram</div></div>
            </div>
            <h2 style="margin-top:18px">Deskripsi</h2>
            <p><?php echo e($item->description ?: '-'); ?></p>
            <form method="post" action="<?php echo e(route('customer.carts.store', $item)); ?>" style="margin-top:18px">
                <?php echo csrf_field(); ?>
                <div class="inline">
                    <label>Qty
                        <input type="number" name="qty" min="1" max="<?php echo e($item->stock); ?>" value="1">
                    </label>
                    <button class="button primary" type="submit" <?php if($item->stock < 1): echo 'disabled'; endif; ?>>Tambah ke Keranjang</button>
                </div>
            </form>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/customer/products/show.blade.php ENDPATH**/ ?>