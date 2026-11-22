@php
    $current = request()->route('scholar');
    $currentSlug = $current instanceof \App\Models\Scholar ? $current->slug : null;
@endphp

<p class="sidebar-section-label">The Four Imams</p>

@foreach ($sidebarScholars as $imam)
    <a href="{{ route('scholars.show', $imam->slug) }}"
        class="sidebar-nav-link {{ $currentSlug === $imam->slug ? 'active' : '' }}" @if ($currentSlug === $imam->slug)
        aria-current="page" @endif>
        <span class="sidebar-madhab-dot dot-{{ $imam->madhab }}"></span>
        <span class="flex-grow-1">
            {{ $imam->name }}
            <br>
            <span class="arabic-sm" dir="rtl" lang="ar">{{ $imam->arabic_name }}</span>
        </span>
    </a>
@endforeach

<hr class="sidebar-divider">
<p class="sidebar-section-label">Navigate</p>
<a href="{{ route('scholars.index') }}"
    class="sidebar-nav-link {{ request()->routeIs('scholars.index') ? 'active' : '' }}">
    <i class="bi bi-grid-3x3-gap sidebar-icon"></i>
    All Scholars
</a>