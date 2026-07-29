<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',
    'description',
    'image' => null,
    'route' => null,
]));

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

foreach (array_filter(([
    'title',
    'description',
    'image' => null,
    'route' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $fallbackImage = asset(config('assets.fallbacks.feature'));
    $imageUrl = filled($image) ? $image : $fallbackImage;
    $href = $route ? route($route) : '#';
?>

<a class="feature-card" href="<?php echo e($href); ?>">
    <span class="feature-image">
        <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($title); ?>" onerror="this.onerror=null;this.src='<?php echo e($fallbackImage); ?>';">
    </span>
    <span class="feature-body">
        <span class="feature-title"><?php echo e($title); ?></span>
        <span class="feature-description"><?php echo e($description); ?></span>
    </span>
</a>
<?php /**PATH /var/www/html/resources/views/components/feature-card.blade.php ENDPATH**/ ?>