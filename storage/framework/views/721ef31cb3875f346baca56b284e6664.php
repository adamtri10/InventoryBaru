

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Detail Order</span>
            <h1><?php echo e($order->invoice_number); ?></h1>
            <p>Dibuat <?php echo e($order->created_at->format('d/m/Y H:i')); ?></p>
        </div>
        <a class="button" href="<?php echo e(route('customer.orders.index')); ?>">Kembali</a>
    </section>

    <section class="panel">
        <div class="detail-list">
            <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $order->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status)]); ?>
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
            <div class="detail-item"><div class="detail-label">Metode Pembayaran</div><div class="detail-value"><?php echo e(str_replace('_', ' ', ucfirst($order->payment_method))); ?></div></div>
            <div class="detail-item"><div class="detail-label">Referensi</div><div class="detail-value"><?php echo e($order->payment_reference ?: '-'); ?></div></div>
            <div class="detail-item"><div class="detail-label">Expired DOKU</div><div class="detail-value"><?php echo e($order->doku_expired_at?->format('d/m/Y H:i') ?: '-'); ?></div></div>
            <div class="detail-item"><div class="detail-label">Dibayar</div><div class="detail-value"><?php echo e($order->paid_at?->format('d/m/Y H:i') ?: '-'); ?></div></div>
        </div>

        <?php if($order->status === \App\Models\Order::STATUS_PENDING): ?>
            <div class="inline" style="margin-top:18px">
                <form method="post" action="<?php echo e(route('customer.orders.pay', $order)); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="button primary" type="submit">Bayar dengan DOKU</button>
                </form>
                <form method="post" action="<?php echo e(route('customer.orders.sync-payment', $order)); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="button" type="submit">Cek Status DOKU</button>
                </form>
            </div>
        <?php endif; ?>

        <h2 style="margin-top:18px">Item Order</h2>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($item->product?->name ?: 'Produk dihapus'); ?></td>
                        <td>Rp <?php echo e(number_format($item->harga, 0, ',', '.')); ?></td>
                        <td><?php echo e($item->qty); ?></td>
                        <td>Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div class="toolbar" style="margin-top:16px;margin-bottom:0">
            <strong>Total</strong>
            <strong>Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></strong>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/customer/orders/show.blade.php ENDPATH**/ ?>