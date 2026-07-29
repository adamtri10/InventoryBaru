@props(['item', 'route'])

<a class="product-card" href="{{ $route }}">
    <span class="product-image">
        @if ($item->image)
            <img src="{{ $item->image }}" alt="{{ $item->name }}">
        @else
            <span class="product-placeholder">{{ strtoupper(substr($item->name, 0, 1)) }}</span>
        @endif
    </span>
    <span class="product-body">
        <span class="product-title">{{ $item->name }}</span>
        <span class="muted">{{ $item->sku }} / {{ $item->category ?: '-' }}</span>
        <span class="product-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
    </span>
</a>
