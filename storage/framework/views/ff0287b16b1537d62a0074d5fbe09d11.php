

<?php
    $fallbackImage = asset(config('assets.fallbacks.login'));
    $image = filled($loginImage) ? $loginImage : $fallbackImage;
    $isAdmin = ($mode ?? 'customer') === 'admin';
?>

<?php $__env->startSection('content'); ?>
    <section class="login-shell">
        <div class="login-visual">
            <img src="<?php echo e($image); ?>" alt="Ilustrasi gudang dan inventory" onerror="this.onerror=null;this.src='<?php echo e($fallbackImage); ?>';">
            <div class="login-visual-copy">
                <span class="eyebrow"><?php echo e($isAdmin ? 'Admin Inventory' : 'Customer'); ?></span>
                <h1><?php echo e($isAdmin ? 'Kelola stok, laporan, dan transaksi gudang dalam satu sistem.' : 'Masuk cepat untuk melihat produk dan membuat pesanan.'); ?></h1>
                <p><?php echo e($isAdmin ? 'Admin hanya dapat masuk melalui Google OAuth dengan akun super admin.' : 'Customer dapat masuk untuk melihat produk, mengelola keranjang, dan membuat pesanan.'); ?></p>
            </div>
        </div>

        <div class="login-card">
            <div>
                <span class="eyebrow"><?php echo e($isAdmin ? 'Secure Access' : 'Email Access'); ?></span>
                <h1><?php echo e($isAdmin ? 'Login Admin' : 'Login Customer'); ?></h1>
                <p><?php echo e($isAdmin ? 'Gunakan Google OAuth dengan akun super admin yang telah ditentukan.' : 'Masuk dengan akun Google apa pun, atau gunakan email dan password customer.'); ?></p>
            </div>

            <?php if($googleConfigured): ?>
                <a class="button primary google-button" href="<?php echo e($isAdmin ? route('admin.auth.google.redirect') : route('auth.google.redirect')); ?>">
                    <span class="google-mark">G</span>
                    <?php echo e($isAdmin ? 'Login Admin dengan Google' : 'Login Customer dengan Google'); ?>

                </a>
            <?php else: ?>
                <div class="status" style="margin:0;background:#fff8e1;border-color:#f2d27c;color:#7a4d00">
                    Google OAuth belum dikonfigurasi.
                </div>
            <?php endif; ?>

            <?php if($isAdmin): ?>
                <p class="muted">Hanya akun Google super admin yang dapat melanjutkan ke dashboard admin.</p>
                <a class="button" href="<?php echo e(route('login')); ?>">Masuk sebagai Customer</a>
            <?php else: ?>
                <?php if($googleConfigured): ?>
                    <div class="auth-divider"><span>atau email dan password</span></div>
                <?php endif; ?>
                <form method="post" action="<?php echo e(route('login.authenticate')); ?>">
                    <?php echo csrf_field(); ?>
                    <label>Email
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required>
                    </label>
                    <label>Password
                        <input type="password" name="password" autocomplete="current-password" required>
                    </label>
                    <button class="button primary" type="submit">Masuk Customer</button>
                    <a class="button" href="<?php echo e(route('register')); ?>">Daftar Customer</a>
                    <a class="button" href="<?php echo e(route('admin.login')); ?>">Login Admin</a>
                </form>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/auth/login.blade.php ENDPATH**/ ?>