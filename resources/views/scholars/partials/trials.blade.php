@if ($scholar->trials)
    <div class="card border-0 shadow-sm trials-card" style="--madhab-color: var(--madhab-{{ $scholar->madhab }})">
        <div class="card-body">
            <h5 class="fw-bold">Trials & Tests of Faith</h5>
            <p>@honor($scholar->trials)</p>
        </div>
    </div>
@else
    <p class="alert alert-secondary">No trials information available.</p>
@endif