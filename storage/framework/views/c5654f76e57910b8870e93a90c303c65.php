

<?php $__env->startSection('content'); ?>
    <section class="toolbar">
        <div>
            <span class="eyebrow">Admin</span>
            <h1>Data Customer</h1>
            <p>Customer terdaftar beserta ringkasan order.</p>
        </div>
        <form class="filter-form" method="get" action="<?php echo e(route('admin.customers.index')); ?>">
            <label>Search
                <input name="search" value="<?php echo e(request('search')); ?>" placeholder="Nama atau email">
            </label>
            <button class="button" type="submit">Cari</button>
        </form>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Total Order</th>
                    <th>Total Belanja</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong><?php echo e($customer->name); ?></strong></td>
                        <td><?php echo e($customer->email); ?></td>
                        <td><?php echo e($customer->orders_count); ?></td>
                        <td>Rp <?php echo e(number_format($customer->total_belanja ?: 0, 0, ',', '.')); ?></td>
                        <td><?php echo e($customer->created_at->format('d/m/Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5">Belum ada customer.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php echo e($customers->links()); ?>

    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/customers/index.blade.php ENDPATH**/ ?>