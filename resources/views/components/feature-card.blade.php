@props([
    'title',
    'description',
    'image' => null,
    'route' => null,
])

@php
    $fallbackImage = asset(config('assets.fallbacks.feature'));
    $imageUrl = filled($image) ? $image : $fallbackImage;
    $href = $route ? route($route) : '#';
@endphp

<a class="feature-card" href="{{ $href }}">
    <span class="feature-image">
        <img src="{{ $imageUrl }}" alt="{{ $title }}" onerror="this.onerror=null;this.src='{{ $fallbackImage }}';">
    </span>
    <span class="feature-body">
        <span class="feature-title">{{ $title }}</span>
        <span class="feature-description">{{ $description }}</span>
    </span>
</a>
