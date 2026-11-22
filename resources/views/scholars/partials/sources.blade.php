@forelse($scholar->sources as $source)
    <div class="card mb-3 border-0 shadow-sm source-card" style="--madhab-color: var(--madhab-{{ $scholar->madhab }})">
        <div class="card-body">
            <h6 class="fw-bold mb-1">@honor($source->title)</h6>
            @if ($source->author)
                <p class="mb-1 text-muted small">@honor($source->author)</p>
            @endif
            @if ($source->details)
                <small class="text-muted d-block">@honor($source->details)</small>
            @endif
            <span
                class="badge {{ $source->status === 'reviewed' ? 'bg-success' : 'bg-secondary' }} mt-2">{{ $source->status_label }}</span>
        </div>
    </div>
@empty
    <p class="alert alert-info">No sources recorded yet.</p>
@endforelse