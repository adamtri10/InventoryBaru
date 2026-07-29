

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Customer</span>
            <h1>Checkout</h1>
            <p>Periksa item dan pilih metode pembayaran.</p>
        </div>
        <a class="button" href="<?php echo e(route('customer.carts.index')); ?>">Kembali ke Keranjang</a>
    </section>

    <section class="grid">
        <div class="panel">
            <h2>Ringkasan Item</h2>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($cart->product->name); ?></td>
                            <td><?php echo e($cart->qty); ?></td>
                            <td>Rp <?php echo e(number_format($cart->subtotal, 0, ',', '.')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <div class="toolbar" style="margin-top:16px;margin-bottom:0">
                <strong>Total</strong>
                <strong>Rp <?php echo e(number_format($total, 0, ',', '.')); ?></strong>
            </div>
        </div>

        <div class="panel">
            <h2>Pembayaran</h2>
            <form method="post" action="<?php echo e(route('customer.checkout.store')); ?>">
                <?php echo csrf_field(); ?>
                <p class="muted">Pembayaran akan dibuka melalui DOKU Checkout sandbox. Setelah pembayaran berhasil, status order, notifikasi, stok, dan Barang Keluar admin akan diperbarui otomatis.</p>
                <button class="button primary" type="submit">Bayar dengan DOKU</button>
            </form>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/customer/checkout/index.blade.php ENDPATH**/ ?>