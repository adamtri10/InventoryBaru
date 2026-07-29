

<?php $__env->startSection('content'); ?>
    <?php
        $badge = [
            'Menunggu Persetujuan' => 'bg-warning',
            'Disetujui' => 'bg-primary',
            'Ditolak' => 'bg-danger',
            'Selesai' => 'bg-success',
        ];
    ?>

    <section class="panel">
        <div class="toolbar">
            <div>
                <span class="eyebrow">Detail Barang Keluar</span>
                <h1>#<?php echo e($barangKeluar->id); ?> - <?php echo e($barangKeluar->item->name); ?></h1>
            </div>
            <a class="button" href="<?php echo e(route('barang-keluar.index')); ?>">Kembali</a>
        </div>

        <div class="detail-list">
            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value"><span class="badge <?php echo e($badge[$barangKeluar->status] ?? 'bg-primary'); ?>"><?php echo e($barangKeluar->status); ?></span></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status Berubah</div>
                <div class="detail-value"><?php echo e($barangKeluar->status_changed_at?->format('d/m/Y H:i') ?: '-'); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Jumlah</div>
                <div class="detail-value"><?php echo e($barangKeluar->quantity); ?> <?php echo e($barangKeluar->item->unit); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Pemohon</div>
                <div class="detail-value"><?php echo e($barangKeluar->requester ?: '-'); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Order</div>
                <div class="detail-value">
                    <?php if($barangKeluar->order): ?>
                        <a href="<?php echo e(route('admin.orders.show', $barangKeluar->order)); ?>"><?php echo e($barangKeluar->order->invoice_number); ?></a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Dibuat Oleh</div>
                <div class="detail-value"><?php echo e($barangKeluar->created_by ?: '-'); ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Catatan</div>
                <div class="detail-value"><?php echo e($barangKeluar->description ?: '-'); ?></div>
            </div>
        </div>

        <form class="inline" method="post" action="<?php echo e(route('barang-keluar.status', $barangKeluar)); ?>" style="margin-top:16px">
            <?php echo csrf_field(); ?>
            <?php echo method_field('patch'); ?>
            <select name="status" aria-label="Ubah status">
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php if($barangKeluar->status === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="button primary" type="submit">Ubah Status</button>
        </form>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Riwayat Perubahan Status</h2>
        <div class="log-list">
            <?php $__empty_1 = true; $__currentLoopData = $barangKeluar->activityLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/barang-keluar/show.blade.php ENDPATH**/ ?>