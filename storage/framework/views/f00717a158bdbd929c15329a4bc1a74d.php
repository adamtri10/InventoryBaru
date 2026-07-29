

<?php
    $dashboardFallback = asset(config('assets.fallbacks.dashboard'));
    $dashboardImage = filled($images['dashboard'] ?? null) ? $images['dashboard'] : $dashboardFallback;
?>

<?php $__env->startSection('content'); ?>
    <section class="hero-banner">
        <img src="<?php echo e($dashboardImage); ?>" alt="Daftar produk inventory" onerror="this.onerror=null;this.src='<?php echo e($dashboardFallback); ?>';">
        <div class="hero-copy">
            <span class="eyebrow">Customer</span>
            <h1>Home Produk</h1>
            <p>Lihat barang aktif, masukkan ke keranjang, lalu checkout untuk membuat order.</p>
            <div class="actions">
                <a class="button primary" href="<?php echo e(route('customer.products.index')); ?>">Lihat Produk</a>
                <a class="button" href="<?php echo e(route('customer.carts.index')); ?>">Keranjang</a>
            </div>
        </div>
    </section>

    <section class="toolbar">
        <div>
            <span class="eyebrow">Produk Terbaru</span>
            <h2>Daftar Produk</h2>
        </div>
    </section>

    <section class="product-grid">
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['item' => $item,'route' => route('customer.products.show', $item)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('customer.products.show', $item))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="panel">Belum ada produk aktif.</div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/customer/home.blade.php ENDPATH**/ ?>