<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name')); ?></title>
    <style>
        :root {
            color-scheme: light;
            --ink: #172026;
            --muted: #667085;
            --line: #d9e2e7;
            --panel: #ffffff;
            --page: #f4f7f6;
            --green: #1f7a5c;
            --green-2: #155d47;
            --blue: #1d5f99;
            --amber: #b7791f;
            --red: #b42318;
            --shadow: 0 18px 45px rgba(23, 32, 38, .10);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--page);
            color: var(--ink);
        }
        header {
            background: #ffffff;
            border-bottom: 1px solid var(--line);
        }
        .wrap { width: min(1180px, calc(100% - 32px)); margin: 0 auto; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 72px; }
        .brand { font-size: 22px; font-weight: 800; }
        .service { color: var(--muted); font-size: 14px; }
        nav { display: flex; gap: 8px; flex-wrap: wrap; }
        nav a, .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }
        nav a.active, .button.primary { background: var(--green); border-color: var(--green); color: #fff; }
        main { padding: 28px 0 44px; }
        h1 { margin: 0 0 8px; font-size: clamp(26px, 4vw, 38px); letter-spacing: 0; }
        h2 { margin: 0 0 16px; font-size: 20px; }
        p { color: var(--muted); }
        .grid { display: grid; grid-template-columns: 1fr 1.45fr; gap: 18px; align-items: start; }
        .cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin: 18px 0; }
        .card, .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 18px;
        }
        .metric { font-size: 30px; font-weight: 800; }
        .muted { color: var(--muted); }
        .status {
            margin: 0 0 18px;
            padding: 12px 14px;
            background: #eaf7f0;
            border: 1px solid #b9e4cd;
            border-radius: 6px;
            color: #14533e;
            font-weight: 700;
        }
        form { display: grid; gap: 12px; }
        label { display: grid; gap: 6px; color: var(--muted); font-size: 13px; font-weight: 700; }
        input, select, textarea {
            width: 100%;
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 9px 10px;
            font: inherit;
            background: #fff;
            color: var(--ink);
        }
        textarea { min-height: 120px; resize: vertical; }
        .row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid var(--line); border-radius: 8px; overflow: hidden; }
        th, td { padding: 11px 12px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { background: #eef4f3; font-size: 13px; color: #344054; }
        tr:last-child td { border-bottom: 0; }
        .danger { color: var(--red); font-weight: 800; }
        .inline { display: flex; gap: 8px; align-items: end; }
        .pill { display: inline-flex; padding: 4px 8px; border-radius: 999px; background: #eef4f3; font-size: 12px; font-weight: 800; }
        .badge { display: inline-flex; align-items: center; justify-content: center; min-height: 24px; padding: 4px 9px; border-radius: 999px; color: #fff; font-size: 12px; font-weight: 900; white-space: nowrap; }
        .bg-warning { background: var(--amber); color: #fff; }
        .bg-primary { background: var(--blue); }
        .bg-success { background: var(--green); }
        .bg-danger { background: var(--red); }
        .toolbar { display: flex; justify-content: space-between; align-items: end; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
        .filter-form { display: flex; grid-template-columns: none; align-items: end; gap: 8px; }
        .detail-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .detail-item { padding: 12px; border: 1px solid var(--line); border-radius: 8px; background: #fff; }
        .detail-label { color: var(--muted); font-size: 12px; font-weight: 900; text-transform: uppercase; }
        .detail-value { margin-top: 4px; font-weight: 800; }
        .log-list { display: grid; gap: 10px; }
        .log-item { border-left: 4px solid var(--blue); padding: 10px 12px; background: #fff; border-radius: 6px; }
        .message-list { display: grid; gap: 12px; }
        .message { border-left: 4px solid var(--blue); }
        .message.unread { border-left-color: var(--red); }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin: 16px 0; }
        .eyebrow { color: var(--green); font-size: 12px; font-weight: 900; letter-spacing: 0; text-transform: uppercase; }
        .login-shell { display: grid; grid-template-columns: 1.1fr .9fr; min-height: calc(100vh - 144px); background: #fff; border: 1px solid var(--line); border-radius: 8px; overflow: hidden; box-shadow: var(--shadow); }
        .login-visual { position: relative; min-height: 620px; background: #10251e; overflow: hidden; }
        .login-visual img { width: 100%; height: 100%; object-fit: cover; display: block; opacity: .86; }
        .login-visual::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(10,31,24,.08), rgba(10,31,24,.86)); }
        .login-visual-copy { position: absolute; left: 34px; right: 34px; bottom: 34px; z-index: 1; }
        .login-visual-copy h1 { color: #fff; max-width: 680px; }
        .login-visual-copy p { color: #d7ebe4; max-width: 560px; font-size: 16px; }
        .login-visual-copy .eyebrow { color: #9be2c0; }
        .login-card { display: grid; align-content: center; gap: 20px; padding: clamp(24px, 5vw, 52px); background: #fff; }
        .login-card .button { width: 100%; }
        .account { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .account-name { color: var(--muted); font-size: 13px; font-weight: 700; }
        .logout-form { display: inline-flex; }
        .google-button { width: 100%; gap: 10px; }
        .google-mark {
            display: inline-grid;
            place-items: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #fff;
            color: var(--green);
            font-weight: 900;
        }
        .checkline {
            display: flex;
            grid-template-columns: none;
            align-items: center;
            gap: 8px;
            color: var(--ink);
        }
        .checkline input {
            width: auto;
            min-height: auto;
        }
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 800;
        }
        .auth-divider::before,
        .auth-divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: var(--line);
        }
        .hero-banner { position: relative; min-height: 340px; display: grid; align-items: end; overflow: hidden; border-radius: 8px; border: 1px solid var(--line); box-shadow: var(--shadow); background: #10251e; margin-bottom: 22px; }
        .hero-banner img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .78; }
        .hero-banner::after { content: ""; position: absolute; inset: 0; background: linear-gradient(90deg, rgba(12,32,26,.90), rgba(12,32,26,.40), rgba(12,32,26,.14)); }
        .hero-copy { position: relative; z-index: 1; padding: clamp(24px, 5vw, 46px); max-width: 720px; }
        .hero-copy h1 { color: #fff; font-size: clamp(34px, 6vw, 58px); }
        .hero-copy p { color: #d7ebe4; font-size: 17px; line-height: 1.7; }
        .hero-copy .eyebrow { color: #9be2c0; }
        .feature-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin: 20px 0; }
        .feature-card { display: grid; gap: 14px; min-height: 100%; padding: 14px; color: var(--ink); text-decoration: none; background: #fff; border: 1px solid var(--line); border-radius: 8px; box-shadow: 0 10px 26px rgba(23,32,38,.06); transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
        .feature-card:hover { transform: translateY(-3px); border-color: #9fcdbc; box-shadow: var(--shadow); }
        .feature-image { display: block; aspect-ratio: 16 / 10; overflow: hidden; border-radius: 7px; background: #eef4f3; }
        .feature-image img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .feature-body { display: grid; gap: 7px; padding: 0 2px 4px; }
        .feature-title { font-size: 17px; font-weight: 900; }
        .feature-description { color: var(--muted); font-size: 14px; line-height: 1.55; }
        .module-intro { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: 18px; align-items: stretch; margin-bottom: 18px; }
        .module-visual { overflow: hidden; border-radius: 8px; border: 1px solid var(--line); background: #eef4f3; min-height: 240px; box-shadow: 0 10px 26px rgba(23,32,38,.06); }
        .module-visual img { width: 100%; height: 100%; min-height: 240px; object-fit: cover; display: block; }
        .module-copy { display: grid; align-content: center; gap: 8px; background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: clamp(20px, 4vw, 34px); }
        .module-copy p { line-height: 1.65; }
        .product-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin: 16px 0; }
        .product-card { display: grid; gap: 12px; color: var(--ink); text-decoration: none; background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 12px; }
        .product-image { display: grid; place-items: center; aspect-ratio: 4 / 3; overflow: hidden; border-radius: 7px; background: #eef4f3; }
        .product-image img, .detail-image { width: 100%; height: 100%; object-fit: cover; display: block; }
        .product-placeholder { font-size: 52px; font-weight: 900; color: var(--green); }
        .product-body { display: grid; gap: 6px; }
        .product-title { font-size: 17px; font-weight: 900; }
        .product-price { font-weight: 900; color: var(--green-2); }
        .table-product { display: flex; gap: 10px; align-items: center; }
        .thumb { width: 56px; height: 56px; object-fit: cover; border-radius: 7px; border: 1px solid var(--line); background: #eef4f3; }
        .thumb-row { display: flex; align-items: center; gap: 10px; }
        .detail-image { aspect-ratio: 4 / 3; border-radius: 8px; border: 1px solid var(--line); background: #eef4f3; }
        .detail-image.empty { display: grid; place-items: center; color: var(--muted); font-weight: 800; }
        .compact { margin: 0; gap: 6px; }
        @media (max-width: 860px) {
            .topbar, .grid, .login-shell, .module-intro { grid-template-columns: 1fr; display: grid; }
            .cards, .row, .feature-grid, .product-grid { grid-template-columns: 1fr; }
            .login-visual { min-height: 360px; }
            .hero-banner { min-height: 420px; }
            table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>
    <header>
        <div class="wrap topbar">
            <div>
                <div class="brand">Inventory Barang</div>
                <div class="service">Modular monolith</div>
            </div>
            <nav>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'admin'): ?>
                        <a class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
                        <a class="<?php echo e(request()->routeIs('admin.barang.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.barang.index')); ?>">CRUD Barang</a>
                        <a class="<?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.orders.index')); ?>">Order</a>
                        <a class="<?php echo e(request()->routeIs('admin.customers.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.customers.index')); ?>">Customer</a>
                        <a class="<?php echo e(request()->routeIs('pencatatan.*') ? 'active' : ''); ?>" href="<?php echo e(route('pencatatan.index')); ?>">Pencatatan</a>
                        <a class="<?php echo e(request()->routeIs('barang-masuk.*') ? 'active' : ''); ?>" href="<?php echo e(route('barang-masuk.index')); ?>">Barang Masuk</a>
                        <a class="<?php echo e(request()->routeIs('barang-keluar.*') ? 'active' : ''); ?>" href="<?php echo e(route('barang-keluar.index')); ?>">Barang Keluar</a>
                        <a class="<?php echo e(request()->routeIs('laporan.*') ? 'active' : ''); ?>" href="<?php echo e(route('laporan.index')); ?>">Cetak Laporan</a>
                        <a class="<?php echo e(request()->routeIs('komunikasi.*') ? 'active' : ''); ?>" href="<?php echo e(route('komunikasi.index')); ?>">Notif & Komunikasi</a>
                    <?php else: ?>
                        <a class="<?php echo e(request()->routeIs('customer.home') ? 'active' : ''); ?>" href="<?php echo e(route('customer.home')); ?>">Home</a>
                        <a class="<?php echo e(request()->routeIs('customer.products.*') ? 'active' : ''); ?>" href="<?php echo e(route('customer.products.index')); ?>">Daftar Produk</a>
                        <a class="<?php echo e(request()->routeIs('customer.carts.*') ? 'active' : ''); ?>" href="<?php echo e(route('customer.carts.index')); ?>">Keranjang</a>
                        <a class="<?php echo e(request()->routeIs('customer.orders.*') ? 'active' : ''); ?>" href="<?php echo e(route('customer.orders.index')); ?>">Riwayat Order</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>
            <?php if(auth()->guard()->check()): ?>
                <div class="account">
                    <span class="account-name"><?php echo e(auth()->user()->name); ?> / <?php echo e(ucfirst(auth()->user()->role)); ?></span>
                    <form class="logout-form" method="post" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="button" type="submit">Logout</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </header>
    <main class="wrap">
        <?php if(session('status')): ?>
            <div class="status"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="status" style="background:#fff1f0;border-color:#f5c2bd;color:#912018">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/layout.blade.php ENDPATH**/ ?>