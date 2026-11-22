@php($isShowPage = ($context ?? 'index') === 'show')

<aside class="source-note alert alert-light border small mt-4" role="note" aria-label="About this content">
    <strong>About this content.</strong>
    Summaries are based on encyclopedias and academic references. Dates follow the Hijri calendar (AH), and some details
    differ between historical sources.
    @if ($isShowPage)
        Where a point could be checked, the Sources tab says so; points we could not check are listed there too, so please
        see the Sources tab before relying on a detail.
    @endif
    This app does not issue religious rulings; please consult qualified scholars.
</aside>