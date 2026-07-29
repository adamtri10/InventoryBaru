

<?php
    $fallbackImage = asset(config('assets.fallbacks.login'));
    $image = filled($loginImage) ? $loginImage : $fallbackImage;
?>

<?php $__env->startSection('content'); ?>
    <section class="login-shell">
        <div class="login-visual">
            <img src="<?php echo e($image); ?>" alt="Ilustrasi gudang dan inventory" onerror="this.onerror=null;this.src='<?php echo e($fallbackImage); ?>';">
            <div class="login-visual-copy">
                <span class="eyebrow">Customer</span>
                <h1>Temukan produk gudang yang tersedia.</h1>
                <p>Akun customer dapat melihat produk, mengelola keranjang, checkout, dan memantau riwayat order.</p>
            </div>
        </div>

        <div class="login-card">
            <div>
                <span class="eyebrow">Registrasi</span>
                <h1>Buat Akun</h1>
                <p>Daftar sebagai customer untuk mulai membuat pesanan.</p>
            </div>

            <form method="post" action="<?php echo e(route('register.store')); ?>">
                <?php echo csrf_field(); ?>
                <label>Nama
                    <input name="name" value="<?php echo e(old('name')); ?>" autocomplete="name" required>
                </label>
                <label>Email
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required>
                </label>
                <label>Password
                    <input type="password" name="password" autocomplete="new-password" required>
                </label>
                <label>Konfirmasi Password
                    <input type="password" name="password_confirmation" autocomplete="new-password" required>
                </label>
                <button class="button primary" type="submit">Daftar Customer</button>
                <a class="button" href="<?php echo e(route('login')); ?>">Kembali Login</a>
            </form>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/auth/register.blade.php ENDPATH**/ ?>