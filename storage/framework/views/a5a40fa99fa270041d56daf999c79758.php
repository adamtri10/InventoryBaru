

<?php $__env->startSection('content'); ?>
    <section class="panel">
        <span class="eyebrow">Admin</span>
        <h1>Edit Barang</h1>
        <form method="post" action="<?php echo e(route('admin.barang.update', $item)); ?>" enctype="multipart/form-data">
            <?php echo method_field('put'); ?>
            <?php echo $__env->make('admin.barang._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/barang/edit.blade.php ENDPATH**/ ?>