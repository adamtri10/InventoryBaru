

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Admin</span>
            <h1><?php echo e($order->invoice_number); ?></h1>
            <p>Detail order customer dan item transaksi.</p>
        </div>
        <a class="button" href="<?php echo e(route('admin.orders.index')); ?>">Kembali</a>
    </section>

    <section class="panel">
        <div class="detail-list">
            <div class="detail-item"><div class="detail-label">Customer</div><div class="detail-value"><?php echo e($order->user?->name ?: '-'); ?></div></div>
            <div class="detail-item"><div class="detail-label">Email</div><div class="detail-value"><?php echo e($order->user?->email ?: '-'); ?></div></div>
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
            <div class="detail-item"><div class="detail-label">Total</div><div class="detail-value">Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></div></div>
            <div class="detail-item"><div class="detail-label">Metode</div><div class="detail-value"><?php echo e(str_replace('_', ' ', ucfirst($order->payment_method))); ?></div></div>
            <div class="detail-item"><div class="detail-label">Referensi</div><div class="detail-value"><?php echo e($order->payment_reference ?: '-'); ?></div></div>
            <div class="detail-item"><div class="detail-label">DOKU Request</div><div class="detail-value"><?php echo e($order->doku_request_id ?: '-'); ?></div></div>
            <div class="detail-item"><div class="detail-label">DOKU Token</div><div class="detail-value"><?php echo e($order->doku_token_id ?: '-'); ?></div></div>
            <div class="detail-item"><div class="detail-label">Expired DOKU</div><div class="detail-value"><?php echo e($order->doku_expired_at?->format('d/m/Y H:i') ?: '-'); ?></div></div>
            <div class="detail-item"><div class="detail-label">Dibayar</div><div class="detail-value"><?php echo e($order->paid_at?->format('d/m/Y H:i') ?: '-'); ?></div></div>
        </div>

        <div class="inline" style="margin-top:14px">
            <?php if($order->doku_payment_url): ?>
                <a class="button" href="<?php echo e($order->doku_payment_url); ?>" target="_blank" rel="noopener">Buka Link DOKU</a>
            <?php endif; ?>
            <form method="post" action="<?php echo e(route('admin.orders.sync-payment', $order)); ?>">
                <?php echo csrf_field(); ?>
                <button class="button" type="submit">Cek Status DOKU</button>
            </form>
        </div>

        <form class="filter-form" method="post" action="<?php echo e(route('admin.orders.status', $order)); ?>" style="margin-top:18px">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <label>Status
                <select name="status">
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(old('status', $order->status) === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <button class="button" type="submit">Simpan Status</button>
        </form>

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
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/orders/show.blade.php ENDPATH**/ ?>