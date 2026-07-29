

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Customer</span>
            <h1>Keranjang</h1>
            <p>Update qty atau hapus produk sebelum checkout.</p>
        </div>
        <div class="actions compact">
            <a class="button" href="<?php echo e(route('customer.products.index')); ?>">Tambah Produk</a>
            <?php if($carts->isNotEmpty()): ?>
                <a class="button primary" href="<?php echo e(route('customer.checkout.index')); ?>">Checkout</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="table-product">
                                <?php if($cart->product->image): ?>
                                    <img class="thumb" src="<?php echo e($cart->product->image); ?>" alt="<?php echo e($cart->product->name); ?>">
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo e($cart->product->name); ?></strong><br>
                                    <span class="muted">Stok <?php echo e($cart->product->stock); ?> <?php echo e($cart->product->unit); ?></span>
                                </div>
                            </div>
                        </td>
                        <td>Rp <?php echo e(number_format($cart->product->price, 0, ',', '.')); ?></td>
                        <td>
                            <form method="post" action="<?php echo e(route('customer.carts.update', $cart)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('patch'); ?>
                                <div class="inline">
                                    <input type="number" name="qty" min="1" max="<?php echo e($cart->product->stock); ?>" value="<?php echo e($cart->qty); ?>" style="max-width:100px">
                                    <button class="button" type="submit">Update</button>
                                </div>
                            </form>
                        </td>
                        <td>Rp <?php echo e(number_format($cart->subtotal, 0, ',', '.')); ?></td>
                        <td>
                            <form method="post" action="<?php echo e(route('customer.carts.destroy', $cart)); ?>" onsubmit="return confirm('Hapus produk dari keranjang?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('delete'); ?>
                                <button class="button" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5">Keranjang masih kosong.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if($carts->isNotEmpty()): ?>
            <div class="toolbar" style="margin-top:16px;margin-bottom:0">
                <strong>Total</strong>
                <strong>Rp <?php echo e(number_format($carts->sum('subtotal'), 0, ',', '.')); ?></strong>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/customer/carts/index.blade.php ENDPATH**/ ?>