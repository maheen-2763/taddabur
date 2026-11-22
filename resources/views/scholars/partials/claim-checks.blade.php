@php
    $groups = [
        'found' => [
            'Found in the cited source',
            'We read this passage in the cited work. It shows what the source says, not that every detail is beyond dispute.',
        ],
        'differs' => [
            'Accounts differ',
            'The sources we found disagree with each other on this point.',
        ],
        'unverified' => [
            'Not verified',
            'We could not check these against a source text. Please treat them with caution.',
        ],
    ];
    $checks = $scholar->claimChecks->groupBy('result');
@endphp

<h5 class="fw-bold mt-4 mb-2">What we checked</h5>

@if ($scholar->claimChecks->isEmpty())
    <p class="alert alert-secondary small">Content here has not been individually checked.</p>
@else
    @foreach ($groups as $result => [$heading, $explanation])
        @if ($checks->has($result))
            <h6 class="fw-semibold mt-3 mb-1">{{ $heading }}</h6>
            <p class="small text-muted mb-2">{{ $explanation }}</p>
            <ul class="list-unstyled">
                @foreach ($checks[$result] as $check)
                    <li class="mb-2 claim-check claim-check-{{ $result }}">
                        @honor($check->claim)
                        @if ($check->source_ref)
                            <small class="text-muted d-block">@honor($check->source_ref)</small>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    @endforeach
@endif