@forelse($scholar->works as $work)
    <div class="card mb-3 border-0 shadow-sm work-card" style="--madhab-color: var(--madhab-{{ $scholar->madhab }})">
        <div class="card-body">
            <h6 class="fw-bold">@honor($work->title)</h6>
            @if ($work->arabic_title)
                <p class="arabic mb-1" dir="rtl" lang="ar">@honor($work->arabic_title)</p>
            @endif
            @if ($work->description)
                <small class="text-muted">@honor($work->description)</small>
            @endif
        </div>
    </div>
@empty
    <p class="alert alert-info">No works are listed yet. We list only works named in the base source.</p>
@endforelse