

<?php $__env->startSection('content'); ?>
    <?php
        $moduleFallback = asset(config('assets.fallbacks.notifikasi'));
        $moduleImage = filled(config('assets.images.notifikasi')) ? config('assets.images.notifikasi') : $moduleFallback;
    ?>

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Notifikasi</span>
            <h1>Notif & Komunikasi</h1>
            <p>Kirim pesan, email koordinasi, dan pantau notifikasi stok menipis antar pengguna dalam satu kanal kerja.</p>
        </div>
        <div class="module-visual">
            <img src="<?php echo e($moduleImage); ?>" alt="Ilustrasi notifikasi dan komunikasi" onerror="this.onerror=null;this.src='<?php echo e($moduleFallback); ?>';">
        </div>
    </section>

    <section class="grid">
        <div class="panel">
            <h2>Kirim Pesan</h2>
            <form method="post" action="<?php echo e(route('komunikasi.store')); ?>">
                <?php echo csrf_field(); ?>
                <label>Jenis
                    <select name="type">
                        <option value="message">Pesan</option>
                        <option value="notification">Notifikasi</option>
                    </select>
                </label>
                <label>Barang Terkait
                    <select name="item_id">
                        <option value="">Tidak terkait barang</option>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($item->id); ?>"><?php echo e($item->sku); ?> - <?php echo e($item->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <label>Subjek <input name="subject" required></label>
                <label>Penerima <input name="recipient" placeholder="Tim Gudang, Purchasing, Supervisor"></label>
                <label>Isi <textarea name="body" required></textarea></label>
                <button class="button primary" type="submit">Kirim</button>
            </form>
        </div>

        <div class="message-list">
            <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="card message <?php echo e($message->read_at ? '' : 'unread'); ?>">
                    <div class="pill"><?php echo e($message->type === 'notification' ? 'Notifikasi' : 'Pesan'); ?></div>
                    <h2 style="margin-top:10px"><?php echo e($message->subject); ?></h2>
                    <p><?php echo e($message->body); ?></p>
                    <p class="muted">
                        <?php echo e($message->recipient ?: 'Semua tim'); ?>

                        <?php if($message->item): ?>
                            / <?php echo e($message->item->sku); ?> - <?php echo e($message->item->name); ?>

                        <?php endif; ?>
                        / <?php echo e($message->created_at->format('d/m/Y H:i')); ?>

                    </p>
                    <?php if (! ($message->read_at)): ?>
                        <form method="post" action="<?php echo e(route('komunikasi.read', $message)); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('patch'); ?>
                            <button class="button" type="submit">Tandai Dibaca</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="panel">Belum ada pesan atau notifikasi.</div>
            <?php endif; ?>

            <?php echo e($messages->links()); ?>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/komunikasi.blade.php ENDPATH**/ ?>