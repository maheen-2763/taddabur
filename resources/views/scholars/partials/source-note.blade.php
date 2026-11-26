@php
    $isShowPage = ($context ?? 'index') === 'show';
    $base = config('scholars.base_source');
@endphp

<aside class="source-note alert alert-light border small mt-4" role="note" aria-label="About this content">
    <strong>About this content.</strong>
    Summaries follow the {{ $base['title'] }} by {{ $base['author'] }} ({{ $base['publisher'] }}, {{ $base['year'] }}).
    Where other sources disagree, this is shown instead of being hidden. Dates follow the Hijri calendar (AH).
    @if ($isShowPage)
        Where a point could be checked, the Sources tab says so; points we could not check are listed there too, so please
        see the Sources tab before relying on a detail.
        @if ($scholar->sources->contains('status', 'reviewed'))
            Some sources have been marked as reviewed; the Sources tab shows which.
        @else
            This section has not yet been reviewed by a scholar.
        @endif
    @else
        Each profile has a Sources tab that shows what was checked and whether a scholar has reviewed it.
    @endif
    This app does not issue religious rulings; please consult qualified scholars.
</aside>