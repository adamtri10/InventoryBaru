

<?php $__env->startSection('content'); ?>
    <?php
        $badge = [
            'Menunggu' => 'bg-warning',
            'Diproses' => 'bg-primary',
            'Diterima' => 'bg-success',
            'Dibatalkan' => 'bg-danger',
        ];
    ?>

    <section class="panel">
        <div class="toolbar">
            <div>
                <span class="eyebrow">Detail Barang Masuk</span>
                <h1>#<?php echo e($barangMasuk->id); ?> - <?php echo e($barangMasuk->item->name); ?></h1>
            </div>
            <a class="button" href="<?php echo e(route('barang-masuk.index')); ?>">Kembali</a>
        </div>

        <div class="detail-list">
            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value"><span class="badge <?php echo e($badge[$barangMasuk->status] ?? 'bg-primary'); ?>"><?php echo e($barangMasuk->status); ?></span></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status Berubah</div>
                <div class="detail-value"><?php echo e($barangMasuk->status_changed_at?->format('d/m/Y H:i') ?: '-'); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Jumlah</div>
                <div class="detail-value"><?php echo e($barangMasuk->quantity); ?> <?php echo e($barangMasuk->item->unit); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Supplier</div>
                <div class="detail-value"><?php echo e($barangMasuk->supplier ?: '-'); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Dibuat Oleh</div>
                <div class="detail-value"><?php echo e($barangMasuk->created_by ?: '-'); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Catatan</div>
                <div class="detail-value"><?php echo e($barangMasuk->description ?: '-'); ?></div>
            </div>
        </div>

        <form class="inline" method="post" action="<?php echo e(route('barang-masuk.status', $barangMasuk)); ?>" style="margin-top:16px">
            <?php echo csrf_field(); ?>
            <?php echo method_field('patch'); ?>
            <select name="status" aria-label="Ubah status">
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php if($barangMasuk->status === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="button primary" type="submit">Ubah Status</button>
        </form>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Riwayat Perubahan Status</h2>
        <div class="log-list">
            <?php $__empty_1 = true; $__currentLoopData = $barangMasuk->activityLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="log-item">
                    <strong><?php echo e($log->description); ?></strong><br>
                    <span class="muted"><?php echo e($log->created_at->format('d/m/Y H:i')); ?> oleh <?php echo e($log->user?->name ?: 'Sistem'); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p>Belum ada riwayat perubahan status.</p>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/barang-masuk/show.blade.php ENDPATH**/ ?>