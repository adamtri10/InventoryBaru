<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['item', 'route']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['item', 'route']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<a class="product-card" href="<?php echo e($route); ?>">
    <span class="product-image">
        <?php if($item->image): ?>
            <img src="<?php echo e($item->image); ?>" alt="<?php echo e($item->name); ?>">
        <?php else: ?>
            <span class="product-placeholder"><?php echo e(strtoupper(substr($item->name, 0, 1))); ?></span>
        <?php endif; ?>
    </span>
    <span class="product-body">
        <span class="product-title"><?php echo e($item->name); ?></span>
        <span class="muted"><?php echo e($item->sku); ?> / <?php echo e($item->category ?: '-'); ?></span>
        <span class="product-price">Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></span>
    </span>
</a>
<?php /**PATH /var/www/html/resources/views/components/product-card.blade.php ENDPATH**/ ?>