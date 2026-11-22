@extends('layouts.app')
@section('title', $chapter->title . ' — ' . $story->title)

@push('styles')
    <style>
        .story-layout {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            gap: 2rem;
            align-items: start;
        }



        @media (max-width: 991.98px) {
            .story-layout {
                grid-template-columns: 1fr;
            }

            .chapter-sidebar {
                display: none;
            }
        }

        /* ── Sidebar (desktop) ── */
        .chapter-sidebar {
            position: sticky;
            top: 92px;
            align-self: start;
            height: calc(100vh - 92px - 24px);
            /* ← ye line add karo */
            max-height: calc(100vh - 92px - 24px);
            overflow: hidden;
            /* ← safety net */
        }

        @media (max-width: 991.98px) {
            .chapter-sidebar {
                display: none;
            }
        }

        .chapter-sidebar-card {
            border-radius: var(--radius);
            border: 1px solid var(--border);
            background: var(--cream);
            max-height: 100%;
            position: relative;
            overflow-y: auto;
            padding: 1.1rem;
        }

        .chapter-nav-item {
            padding: 0.6rem 0.85rem;
            border-radius: var(--radius);
            font-size: 0.84rem;
            color: var(--ink-soft);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.18s;
            margin-bottom: 0.2rem;
        }

        .chapter-nav-item:hover {
            background: rgba(27, 94, 59, 0.05);
            color: var(--emerald);
        }

        .chapter-nav-item.active {
            background: rgba(27, 94, 59, 0.08);
            color: var(--emerald-light);
            font-weight: 600;
        }

        .chapter-nav-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(27, 94, 59, 0.08);
            color: var(--emerald-light);
            font-size: 0.68rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .chapter-nav-item.active .chapter-nav-num {
            background: var(--gold);
            color: white;
        }

        .chapter-nav-num.completed {
            background: var(--emerald-light);
            color: white;
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-family: var(--font-heading);
            margin-bottom: 0.6rem;
        }

        /* ── Progress bar ── */
        .progress-bar-islamic {
            height: 5px;
            background: var(--border);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-bar-islamic-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--emerald), var(--gold));
            border-radius: 3px;
            transition: width 0.5s ease;
        }

        .chapter-count {
            color: var(--gold-dark);
        }

        [data-bs-theme="dark"] .chapter-count {
            color: var(--gold-light);
        }


        /* ── Reading content ── */

        .reading-column {
            max-width: 48rem;
            margin-inline: auto;
        }

        .story-content {
            font-family: var(--font-body);
            font-size: calc(clamp(1.02rem, 0.96rem + 0.35vw, 1.15rem) * var(--read-scale, 1));
            overflow-wrap: break-word;
            line-height: 1.9;
            color: var(--ink);
        }

        .story-content p {
            margin-bottom: 1.25rem;
        }

        .story-content em {
            color: var(--emerald-dark);
            font-style: italic;
        }

        .story-content strong {
            color: var(--ink);
        }

        .story-content blockquote {
            background: rgba(27, 94, 59, 0.04);
            border-left: 3px solid var(--gold);
            border-radius: 0 var(--radius) var(--radius) 0;
            padding: 1.1rem 1.5rem;
            margin: 1.5rem 0;
            color: var(--gold-dark);
        }

        [data-bs-theme="dark"] .story-content blockquote {
            color: var(--gold-light);
        }

        .story-content blockquote p:first-child[style] {
            font-family: 'Amiri', 'Scheherazade New', serif;
            font-size: calc(1.5rem * var(--read-scale, 1)) !important;
            direction: rtl;
            text-align: right;
            line-height: 2;
            color: var(--emerald-light);
            margin-bottom: 0.6rem;
        }

        .story-content blockquote small {
            color: var(--gold);
            font-size: 0.78rem;
            font-style: normal;
        }

        .story-content img,
        .story-content table {
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 575.98px) {
            .story-content {
                line-height: 1.85;
            }

            .story-content p {
                margin-bottom: 1.1rem;
            }

            .story-content blockquote {
                padding: 0.9rem 1rem;
                margin: 1.25rem 0;
            }

            .story-content blockquote p:first-child[style] {
                font-size: calc(1.3rem * var(--read-scale, 1)) !important;
                line-height: 1.95;
            }
        }

        .story-content blockquote .arabic-symbol {
            color: inherit;
        }

        .story-content p .arabic-symbol {
            color: inherit;
        }

        [data-bs-theme="dark"] .story-content p .arabic-symbol {
            color: inherit;
        }

        /* ── Quran reference chips ── */
        .quran-ref-chip {
            background: rgba(27, 94, 59, 0.08);
            border: 1px solid rgba(27, 94, 59, 0.18);
            border-radius: 50px;
            padding: 0.22rem 0.7rem;
            font-size: 0.76rem;
            color: var(--emerald-light);
            text-decoration: none;
            transition: all 0.18s;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .quran-ref-chip:hover {
            background: var(--emerald);
            color: white;
            border-color: var(--emerald);
        }

        /* ── Mobile chapter selector ── */
        .mobile-chapter-select {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 0.6rem 0.9rem;
            font-size: 0.85rem;
            background: var(--cream);
            width: 100%;
        }

        .mobile-chapter-select {
            color: var(--ink);
            cursor: pointer;
        }

        .chapter-dropdown-menu {
            max-height: 60vh;
            overflow-y: auto;
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .chapter-dropdown-menu .dropdown-item {
            white-space: normal;
            font-size: 0.85rem;
            color: var(--ink);
            padding: 0.75rem 0.9rem;
            min-height: 44px;
        }

        .chapter-dropdown-menu .dropdown-item.active {
            background: rgba(27, 94, 59, 0.1);
            color: var(--emerald);
            font-weight: 600;
        }

        [data-bs-theme="dark"] .chapter-dropdown-menu .dropdown-item.active {
            color: var(--emerald-light);
        }

        /* ── Completion card ── */
        .completion-card {
            border-radius: var(--radius);
            background: linear-gradient(150deg, var(--emerald-dark), var(--emerald));
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .completion-card>* {
            position: relative;
            z-index: 1;
        }

        .cc-arabic {
            font-family: 'Amiri', serif;
            font-size: 1.8rem;
            color: rgba(255, 255, 255, 0.85);
        }

        .cc-title {
            color: white;
        }

        .cc-text {
            color: rgba(255, 255, 255, 0.78);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .cc-stats {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.78rem;
            margin-bottom: 1.25rem;
        }

        .cc-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.6rem;
        }

        .cc-btn-gold {
            background: var(--gold);
            color: #1A1A2E;
            font-weight: 600;
        }

        .cc-btn-gold:hover {
            background: var(--gold-light);
        }

        .cc-btn-ghost {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.45);
        }

        .cc-btn-ghost:hover {
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        @media (max-width: 575.98px) {
            .completion-card {
                padding: 1.5rem 1.1rem;
            }

            .cc-actions .btn {
                width: 100%;
            }
        }

        .completion-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        /* ── Prev / Mark / Next ── */
        .chapter-actions {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: stretch;
            gap: 0.75rem;
        }

        .chapter-nav-spacer {
            display: none;
        }

        .chapter-nav-btn {
            display: flex;
            align-items: center;
            width: fit-content;
            min-width: 0;
            max-width: 100%;
            padding: 0.7rem 1rem;
        }

        .chapter-nav-btn.prev {
            grid-column: 1;
            justify-self: start;
        }

        .chapter-mark-btn {
            grid-column: 2;
            white-space: nowrap;
        }

        .chapter-nav-btn.next {
            grid-column: 3;
            justify-self: end;
        }

        .chapter-nav-title {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Mobile: Mark as Read upar full-width, Prev/Next neeche barabar width me */
        @media (max-width: 575.98px) {
            .chapter-actions {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .chapter-mark-btn {
                grid-column: 1 / -1;
                order: -1;
                width: 100%;
            }

            .chapter-nav-btn {
                width: 100%;
                min-width: 0;
                padding: 0.7rem 0.8rem;
                font-size: 0.85rem;
            }

            .chapter-nav-btn.prev {
                grid-column: 1;
            }

            .chapter-nav-btn.next {
                grid-column: 2;
            }
        }

        /* ── Breadcrumb ── */
        .chapter-crumbs {
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            min-width: 0;
        }

        .chapter-crumb-link {
            color: var(--muted);
            text-decoration: none;
            flex-shrink: 0;
        }

        .chapter-crumb-link:hover {
            color: var(--emerald);
        }

        .chapter-crumb-sep {
            margin: 0 0.5rem;
            color: var(--border);
            flex-shrink: 0;
        }

        .chapter-crumb-story {
            flex-shrink: 1;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* ── Segmented progress ── */
        .chapter-segs {
            display: flex;
            gap: 4px;
        }

        .chapter-seg {
            position: relative;
            flex: 1;
            height: 8px;
            border-radius: 4px;
            background: var(--border);
            transition: background 0.3s ease;
        }

        /* tap area bada, mobile pe 8px ki bar dabana mushkil hota hai */
        .chapter-seg::after {
            content: '';
            position: absolute;
            inset: -10px 0;
        }

        .chapter-seg.done {
            background: linear-gradient(90deg, var(--emerald), var(--gold));
        }

        .chapter-seg.current {
            box-shadow: 0 0 0 2px var(--gold);
        }

        .chapter-complete-toast {
            width: max-content;
            max-width: calc(100vw - 1.5rem);
        }

        .chapter-complete-toast .toast-ar {
            font-family: 'Amiri', serif;
            font-size: 1.3rem;
            color: var(--gold-light);
        }

        .chapter-complete-toast .toast-txt {
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.9);
            margin-left: 0.6rem;
        }

        @media (max-width: 575.98px) {
            .chapter-complete-toast {
                top: 72px !important;
                padding: 0.65rem 1.1rem !important;
            }

            .chapter-complete-toast .toast-ar {
                font-size: 1.15rem;
            }

            .chapter-complete-toast .toast-txt {
                font-size: 0.85rem;
                white-space: nowrap;
            }
        }

        .read-size-ctrl {
            display: inline-flex;
            border: 1px solid var(--border);
            border-radius: 50px;
            overflow: hidden;
        }

        .read-size-ctrl button {
            background: transparent;
            border: 0;
            color: var(--ink-soft);
            padding: 0.35rem 0.85rem;
            min-width: 44px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .read-size-ctrl button+button {
            border-left: 1px solid var(--border);

        }

        .read-size-ctrl button:hover {
            background: rgba(27, 94, 59, 0.06);
            color: var(--emerald-light);
        }

        .story-content .arabic-symbol {
            font-size: 1.1em;
            color: var(--emerald);
            unicode-bidi: isolate;
        }

        [data-bs-theme="dark"] .story-content .arabic-symbol {
            color: var(--emerald-light);
        }

        .sources-box {
            margin: 2rem 0 1.5rem;
            padding: 1.1rem 1.25rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: rgba(27, 94, 59, 0.03);
        }

        .sources-title {
            margin: 0 0 0.9rem;
            font-size: 0.75rem;
            font-family: var(--font-heading);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .sources-row {
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
            padding: 0.6rem 0;
        }

        .sources-row+.sources-row {
            border-top: 1px solid var(--border);
        }

        .src-badge {
            flex: 0 0 5.5rem;
            text-align: center;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.2rem 0.5rem;
            border-radius: 50px;
        }

        .src-quran {
            background: rgba(27, 94, 59, 0.1);
            color: var(--emerald);
        }

        .src-hadith {
            background: rgba(180, 130, 40, 0.12);
            color: var(--gold-dark);
        }

        .src-scholarly {
            background: rgba(100, 100, 120, 0.12);
            color: var(--ink-soft);
        }

        .src-tradition {
            border: 1px dashed var(--gold);
            color: var(--gold-dark);
        }

        .sources-body,
        .sources-list {
            min-width: 0;
            font-size: 0.85rem;
            line-height: 1.7;
            color: var(--ink-soft);
        }

        .sources-list {
            margin: 0;
            padding-left: 1rem;
        }

        .sources-note {
            margin: 0.4rem 0 0;
            font-size: 0.78rem;
            color: var(--muted);
        }

        [data-bs-theme="dark"] .src-quran {
            color: var(--emerald-light);
        }

        [data-bs-theme="dark"] .src-hadith,
        [data-bs-theme="dark"] .src-tradition {
            color: var(--gold-light);
        }

        @media (max-width: 575.98px) {
            .sources-row {
                flex-direction: column;
                gap: 0.4rem;
            }

            .src-badge {
                flex: none;
                align-self: flex-start;
            }
        }

        .read-progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0;
            background: linear-gradient(90deg, var(--emerald), var(--gold));
            z-index: 1090;
            pointer-events: none;
        }

        .chapter-nav-btn.next.pulse {
            animation: nextNudge 1.2s ease 2;
        }

        @keyframes nextNudge {
            50% {
                transform: translateX(4px);
                box-shadow: 0 0 0 4px rgba(27, 94, 59, 0.18);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .chapter-nav-btn.next.pulse {
                animation: none;
            }
        }

        .icon-btn {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--ink-soft);
            width: 44px;
            height: 40px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.18s;
        }

        .icon-btn:hover {
            color: var(--emerald-light);
            border-color: var(--emerald-light);
        }

        .icon-btn.on {
            color: var(--gold-dark);
            border-color: var(--gold);
            background: rgba(180, 130, 40, 0.1);
        }

        [data-bs-theme="dark"] .icon-btn.on {
            color: var(--gold-light);
        }


        /* ── Ayah slide-in panel ── */
        .ayah-panel {
            width: min(420px, 100vw);
            background: var(--cream);
            color: var(--ink);
        }

        .ayah-panel .offcanvas-header {
            border-bottom: 1px solid var(--border);
        }

        .ayah-panel-item+.ayah-panel-item {
            border-top: 1px solid var(--border);
            margin-top: 1.1rem;
            padding-top: 1.1rem;
        }

        .ayah-panel-num {
            font-size: 0.72rem;
            color: var(--muted);
            font-family: var(--font-heading);
            letter-spacing: 0.05em;
        }

        .ayah-panel-ar {
            font-family: 'Amiri', 'Scheherazade New', serif;
            font-size: 1.6rem;
            line-height: 2;
            direction: rtl;
            text-align: right;
            color: var(--emerald-light);
            margin: 0.3rem 0 0.6rem;
        }

        .ayah-panel-tr {
            font-size: 0.92rem;
            line-height: 1.75;
            color: var(--ink);
        }

        .ayah-panel-src {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 1rem;
        }

        .ayah-panel .offcanvas-body {
            overflow-x: hidden;
        }

        .ayah-panel-ar {
            overflow-wrap: anywhere;
        }

        @media (max-width: 575.98px) {
            .ayah-panel-ar {
                font-size: 1.4rem;
            }
        }

        /* ── Chapter notes list (modal) ── */
        .chapter-notes-list {
            max-height: 40vh;
            overflow-y: auto;
        }

        .note-item {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 0.7rem 0.85rem;
            margin-bottom: 0.5rem;
            background: var(--cream);
        }

        .note-item-text {
            font-size: 0.88rem;
            line-height: 1.6;
            color: var(--ink);
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .note-item-actions {
            display: flex;
            gap: 0.9rem;
            margin-top: 0.4rem;
        }

        .note-item-actions button {
            background: none;
            border: 0;
            padding: 0;
            font-size: 0.76rem;
            color: var(--muted);
        }

        .note-item-actions button:hover {
            color: var(--emerald-light);
        }

        .note-item-actions .note-del:hover {
            color: #dc3545;
        }

        /* ── Keyboard hint (sirf keyboard/mouse wale devices pe) ── */
        .key-hint {
            display: none;
            flex-shrink: 0;
            font-family: inherit;
            font-size: 0.75rem;
            line-height: 1;
            padding: 0.2rem 0.45rem;
            border-radius: 4px;
            margin: 3px;
            color: inherit;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        @media (hover: hover) and (pointer: fine) {
            .key-hint {
                display: inline-block;
            }

            .chapter-nav-btn .nav-arrow-icon {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    <div id="readProgressBar" class="read-progress-bar" aria-hidden="true"></div>
    <div class="container py-4">

        {{-- Breadcrumb --}}
        <nav class="chapter-crumbs mb-3">
            <a href="{{ route('stories.index') }}" class="chapter-crumb-link">Stories</a>
            <span class="chapter-crumb-sep">/</span>
            <a href="{{ route('stories.show', $story->slug) }}" class="chapter-crumb-link chapter-crumb-story"
                title="{{ $story->title }}"> {!! \App\Helpers\ArabicHelper::wrapHonorificsInHtml($story->title) !!}
            </a>
        </nav>

        {{-- Progress strip (logged-in users only) --}}
        @auth
            @php
                $pct = $totalChapters > 0 ? round(($completedChaptersCount / $totalChapters) * 100) : 0;
                $useSegments = $totalChapters > 0 && $totalChapters <= 12;
            @endphp
            <div class="chapter-progress mb-4">
                @if ($useSegments)
                    <div class="chapter-segs">
                        @foreach ($allChapters as $ch)
                            <a href="{{ route('stories.chapter', [$story->slug, $ch->slug]) }}"
                                class="chapter-seg {{ in_array($ch->id, $completedChapterIds ?? []) ? 'done' : '' }} {{ $ch->id === $chapter->id ? 'current' : '' }}"
                                title="{{ $ch->order }}. {{ $ch->title }}"></a>
                        @endforeach
                    </div>
                @else
                    <div class="progress-bar-islamic">
                        <div class="progress-bar-islamic-fill" id="progressFill" style="width:{{ $pct }}%"></div>
                    </div>
                @endif
                <div class="d-flex justify-content-between mt-2">
                    <span class="text-muted" style="font-size:0.78rem">Your progress</span>
                    <span class="text-muted" style="font-size:0.78rem" id="progressText">{{ $pct }}% completed</span>
                </div>
            </div>
        @endauth
        {{-- Mobile chapter selector --}}
        <div class="d-lg-none mb-3 dropdown">
            <button class="mobile-chapter-select d-flex justify-content-between align-items-center text-start" type="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <span class="text-truncate">{{ $chapter->order }}. {{ $chapter->title }}</span>
                <i class="bi bi-chevron-down ms-2"></i>
            </button>
            <ul class="dropdown-menu w-100 chapter-dropdown-menu">
                @foreach ($allChapters as $ch)
                    <li>
                        <a class="dropdown-item {{ $ch->id === $chapter->id ? 'active' : '' }}"
                            href="{{ route('stories.chapter', [$story->slug, $ch->slug]) }}">
                            {{ in_array($ch->id, $completedChapterIds ?? []) ? '✓' : $ch->order }}. {{ $ch->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="story-layout">

            {{-- ═══════════════════════════
            LEFT — Sidebar (desktop only)
            ════════════════════════════ --}}
            <aside class="chapter-sidebar">
                <div class="chapter-sidebar-card">

                    <p class="sidebar-section-title">Chapters</p>
                    @foreach ($allChapters as $ch)
                        <a href="{{ route('stories.chapter', [$story->slug, $ch->slug]) }}"
                            class="chapter-nav-item {{ $ch->id === $chapter->id ? 'active' : '' }}">
                            <span
                                class="chapter-nav-num {{ in_array($ch->id, $completedChapterIds ?? []) ? 'completed' : '' }}">
                                @if (in_array($ch->id, $completedChapterIds ?? []))
                                    <i class="bi bi-check-lg" style="font-size:0.75rem"></i>
                                @else
                                    {{ $ch->order }}
                                @endif
                            </span>
                            {{ $ch->title }}
                            @if (in_array($ch->id, $completedChapterIds ?? []))
                                <i class="bi bi-check-circle-fill ms-auto"
                                    style="font-size:0.7rem; color:var(--emerald-light); flex-shrink:0"></i>
                            @endif
                        </a>
                    @endforeach


                    <hr class="divider-gold my-3">
                    <div style="font-size:0.76rem; color:var(--muted)">
                        @if ($story->read_time_minutes)
                            <div class="mb-1">
                                <i class="bi bi-clock me-1"></i>
                                {{ $story->read_time_minutes }} min total read
                            </div>
                        @endif
                        @if ($story->prophet)
                            <div>
                                <i class="bi bi-person me-1"></i>
                                {!! $story->prophet->display_name_html !!}
                            </div>
                        @endif
                    </div>

                </div>
            </aside>

            {{-- ═══════════════════════════
            RIGHT — Chapter content
            ════════════════════════════ --}}
            <article class="reading-column">
                {{-- Chapter header --}}
                <div class="mb-4">
                    <span class="chapter-count"
                        style="font-size:0.78rem; font-family:var(--font-heading); letter-spacing:0.05em">
                        CHAPTER {{ $chapter->order }} OF {{ $allChapters->count() }}
                    </span>
                    <h1 class="heading-font mt-1 mb-0" style="font-size:clamp(1.5rem,4vw,2.2rem)">
                        {{ $chapter->title }}

                    </h1>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="text-muted" style="font-size:0.85rem">
                            @if ($chapter->read_time_minutes)
                                <i class="bi bi-clock me-1"></i>{{ $chapter->read_time_minutes }} min read
                            @endif
                        </span>

                        <div class="d-flex align-items-center gap-2">
                            @auth
                                <button type="button" id="bookmarkBtn" class="icon-btn {{ $isBookmarked ? 'on' : '' }}"
                                    onclick="toggleBookmark({{ $chapter->id }})"
                                    aria-pressed="{{ $isBookmarked ? 'true' : 'false' }}" aria-label="Bookmark this chapter"
                                    title="Bookmark">
                                    <i class="bi {{ $isBookmarked ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
                                </button>
                                <button type="button" class="icon-btn" data-bs-toggle="modal" data-bs-target="#noteModal"
                                    aria-label="Add a note" title="Add a note">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            @endauth
                            <div class="read-size-ctrl" role="group" aria-label="Text size">
                                <button type="button" onclick="setReadScale(-1)" aria-label="Smaller text">A−</button>
                                <button type="button" onclick="setReadScale(1)" aria-label="Larger text">A+</button>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Chapter image --}}
                @if ($chapter->image)
                    <img src="{{ asset('storage/' . $chapter->image) }}" alt="{{ $chapter->title }}"
                        class="img-fluid rounded mb-4 w-100" style="max-height:350px; object-fit:cover">
                @endif

                {{-- Chapter body --}}
                <div class="story-content">
                    {!! \App\Helpers\ArabicHelper::wrapHonorificsInHtml($chapter->content) !!}
                </div>
                @include('stories.partials.chapter-sources')


                <hr class="divider-gold">

                {{-- Navigation --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    {{-- Navigation --}}
                    <div class="chapter-actions mb-4">

                        @if ($prevChapter)
                            <a href="{{ route('stories.chapter', [$story->slug, $prevChapter->slug]) }}"
                                class="btn-emerald btn chapter-nav-btn prev" title="{{ $prevChapter->title }}">
                                <i class="bi bi-arrow-left me-2 nav-arrow-icon"></i>
                                <kbd class="key-hint me-2" aria-hidden="true">←</kbd>
                                <span class="chapter-nav-title">{{ $prevChapter->title }}</span>
                            </a>
                        @else
                            <div class="chapter-nav-spacer"></div>
                        @endif

                        @auth
                            @if ($isChapterCompleted)
                                <button class="btn-gold btn chapter-mark-btn" disabled style="opacity:0.85">
                                    <i class="bi bi-check-circle-fill me-1"></i>Completed
                                </button>
                            @else
                                <button id="markCompleteBtn" class="btn-gold btn chapter-mark-btn"
                                    onclick="markComplete('{{ $story->slug }}', '{{ $chapter->slug }}')">
                                    <i class="bi bi-check-circle me-1"></i>Mark as Read
                                </button>
                            @endif
                        @endauth

                        @if ($nextChapter)
                            <a href="{{ route('stories.chapter', [$story->slug, $nextChapter->slug]) }}"
                                class="btn-emerald btn chapter-nav-btn next" title="{{ $nextChapter->title }}">
                                <span class="chapter-nav-title">{{ $nextChapter->title }}</span>
                                <kbd class="key-hint ms-2" aria-hidden="true">→</kbd>
                                <i class="bi bi-arrow-right ms-2 nav-arrow-icon"></i> </a>
                        @else
                            <div class="chapter-nav-spacer"></div>
                        @endif

                    </div>
                </div>

                {{-- Story completed --}}
                @if ($isStoryCompleted)
                    <div class="completion-card" id="completionCard">
                        <div class="cc-arabic">الْحَمْدُ لِلَّٰهِ</div>
                        <h5 class="heading-font mt-2 mb-1 cc-title">Story Completed</h5>
                        <p class="cc-text">You have completed {{ $story->title }}.</p>
                        <p class="cc-stats">
                            {{ $totalChapters }} {{ Str::plural('chapter', $totalChapters) }}
                            @if ($story->read_time_minutes) · {{ $story->read_time_minutes }} min read @endif
                        </p>
                        <div class="cc-actions">
                            <a href="{{ route('stories.index') }}" class="btn cc-btn-gold">Explore More Stories</a>
                            <a href="{{ route('stories.show', $story->slug) }}" class="btn cc-btn-ghost">Back to Story</a>
                        </div>
                    </div>
                @endif

            </article>
        </div>
    </div>
    <div class="offcanvas offcanvas-end ayah-panel" tabindex="-1" id="ayahPanel" aria-labelledby="ayahPanelLabel">
        <div class="offcanvas-header">
            <h6 class="heading-font mb-0" id="ayahPanelLabel">Ayah</h6>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close" title="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div id="ayahPanelBody"></div>
            <a id="ayahPanelFull" href="#" class="btn btn-outline-secondary btn-sm w-100 mt-4">
                Read in Qur'an reader
            </a>
        </div>
    </div>
    @auth
        <div class="modal fade" id="noteModal" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:var(--radius); border:1px solid var(--border)">
                    <div class="modal-body p-4">
                        <h6 class="heading-font mb-1" id="noteModalLabel">Add a note</h6>
                        <p class="text-muted small mb-3">{{ $story->title }} — {{ $chapter->title }}</p>
                        <div id="chapterNotesList" class="chapter-notes-list mb-3"></div>
                        <textarea id="noteContent" class="form-control mb-3" rows="5" maxlength="2000"
                            placeholder="What did you learn or want to remember?"></textarea>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="saveNoteBtn" class="btn-emerald btn w-50" onclick="saveNote()">Save
                                note</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth
    @push('scripts')
        <script>
            const storiesIndexUrl = "{{ route('stories.index') }}";
            const storyShowUrl = "{{ route('stories.show', $story->slug) }}";
            const storyTitle = @json($story->title);
            const storyStats = @json($totalChapters . ' ' . Str::plural('chapter', $totalChapters) . ($story->read_time_minutes ? ' · ' . $story->read_time_minutes . ' min read' : ''));

            function markComplete(storySlug, chapterSlug) {
                const btn = document.getElementById('markCompleteBtn');
                if (!btn || btn.disabled) return;

                const originalHtml = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving...';

                fetch(`/stories/${storySlug}/chapters/${chapterSlug}/complete`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                    .then(r => {
                        if (!r.ok) throw new Error(r.status);
                        return r.json();
                    })
                    .then(data => {
                        btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Completed';

                        const fill = document.getElementById('progressFill');
                        if (fill) fill.style.width = data.percentage + '%';

                        document.querySelector('.chapter-seg.current')?.classList.add('done');

                        const progressText = document.getElementById('progressText');
                        if (progressText) progressText.textContent = data.percentage + '% completed';

                        const navNum = document.querySelector('.chapter-nav-item.active .chapter-nav-num');
                        if (navNum) {
                            navNum.classList.add('completed');
                            navNum.innerHTML = '<i class="bi bi-check-lg" style="font-size:0.75rem"></i>';
                        }

                        document.querySelector('.chapter-nav-btn.next')?.classList.add('pulse');

                        if (data.isStoryCompleted) {
                            showStoryCompletedBanner();
                        } else {
                            showCompletionToast();
                        }
                    })
                    .catch(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                        showFlash('Could not save. Please try again.', 'error');
                    });
            }

            function showStoryCompletedBanner() {
                if (document.getElementById('completionCard')) return;

                const article = document.querySelector('article');
                const banner = document.createElement('div');
                banner.className = 'completion-card';
                banner.id = 'completionCard';
                banner.innerHTML = `
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="cc-arabic">الْحَمْدُ لِلَّٰهِ</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <h5 class="heading-font mt-2 mb-1 cc-title">Story Completed</h5>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <p class="cc-text"></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <p class="cc-stats"></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="cc-actions">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="${storiesIndexUrl}" class="btn cc-btn-gold">Explore More Stories</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="${storyShowUrl}" class="btn cc-btn-ghost">Back to Story</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                `;
                banner.querySelector('.cc-text').textContent = `You have completed ${storyTitle}.`;
                banner.querySelector('.cc-stats').textContent = storyStats;
                article.appendChild(banner);

                banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }


            function showCompletionToast() {
                const existing = document.querySelector('.chapter-complete-toast');
                if (existing) existing.remove();

                const toast = document.createElement('div');
                toast.className = 'chapter-complete-toast';
                toast.innerHTML = `
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <span class="toast-ar">الْحَمْدُ لِلَّٰهِ</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <span class="toast-txt">Chapter completed</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    `;
                toast.style.cssText =
                    `
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            position: fixed;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            top: 80px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            left: 50%;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            transform: translateX(-50%) translateY(-12px);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            background: linear-gradient(135deg, var(--emerald-dark), var(--emerald));
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            padding: 0.75rem 1.5rem;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    border-radius: 50px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                box-shadow: 0 8px 24px rgba(0,0,0,0.25);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                z-index: 9999;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                display: flex;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                align-items: center;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                opacity: 0;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                transition: opacity 0.35s ease, transform 0.35s ease;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            `;
                document.body.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.style.opacity = '1';
                    toast.style.transform = 'translateX(-50%) translateY(0)';
                });

                setTimeout(() => {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 350);
                }, 2800);
            }

            const sidebarCard = document.querySelector('.chapter-sidebar-card');
            const activeNav = document.querySelector('.chapter-nav-item.active');
            if (sidebarCard && activeNav) {
                sidebarCard.scrollTop = activeNav.offsetTop - sidebarCard.clientHeight / 2;
            }

            (function () {
                const content = document.querySelector('.story-content');
                if (!content) return;

                const MIN = 0.9, MAX = 1.4, STEP = 0.1;
                let scale = 1;
                try { scale = parseFloat(localStorage.getItem('readScale')) || 1; } catch (e) { }
                scale = Math.min(MAX, Math.max(MIN, scale));
                content.style.setProperty('--read-scale', scale);

                window.setReadScale = function (dir) {
                    scale = Math.round(Math.min(MAX, Math.max(MIN, scale + dir * STEP)) * 10) / 10;
                    content.style.setProperty('--read-scale', scale);
                    try { localStorage.setItem('readScale', scale); } catch (e) { }
                };
            })();


            const prevUrl = @json($prevChapter ? route('stories.chapter', [$story->slug, $prevChapter->slug]) : null);
            const nextUrl = @json($nextChapter ? route('stories.chapter', [$story->slug, $nextChapter->slug]) : null);

            // ← / → se Prev/Next chapter
            document.addEventListener('keydown', function (e) {
                if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return;
                if (document.body.classList.contains('modal-open')) return;
                if (document.querySelector('.offcanvas.show')) return;

                const tag = (e.target.tagName || '').toLowerCase();
                if (['input', 'textarea', 'select'].includes(tag) || e.target.isContentEditable) return;

                if (e.key === 'ArrowLeft' && prevUrl) window.location.href = prevUrl;
                if (e.key === 'ArrowRight' && nextUrl) window.location.href = nextUrl;
            });

            // Chapter ke andar scroll progress
            (function () {
                const content = document.querySelector('.story-content');
                const bar = document.getElementById('readProgressBar');
                if (!content || !bar) return;

                let ticking = false;

                function update() {
                    const rect = content.getBoundingClientRect();
                    const p = Math.min(1, Math.max(0, (window.innerHeight - rect.top) / rect.height));
                    bar.style.width = (p * 100) + '%';
                    ticking = false;
                }

                window.addEventListener('scroll', function () {
                    if (!ticking) {
                        requestAnimationFrame(update);
                        ticking = true;
                    }
                }, { passive: true });

                window.addEventListener('resize', update);
                update();
            })();


            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const noteStoryId = {{ $story->id }};
            const noteTitle = @json(Str::limit($story->title . ' — ' . $chapter->title, 250));

            function toggleBookmark(chapterId) {
                const btn = document.getElementById('bookmarkBtn');
                if (!btn || btn.disabled) return;
                btn.disabled = true;

                fetch("{{ route('bookmarks.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ type: 'chapter', id: chapterId })
                })
                    .then(r => {
                        if (!r.ok) throw new Error(r.status);
                        return r.json();
                    })
                    .then(data => {
                        const on = data.status === 'added';
                        btn.classList.toggle('on', on);
                        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
                        btn.querySelector('i').className = 'bi ' + (on ? 'bi-bookmark-fill' : 'bi-bookmark');
                        showFlash(on ? 'Chapter Bookmarked' : 'Bookmark Removed', 'success');
                    })
                    .catch(() => showFlash('Could not update bookmark. Please try again.', 'error'))
                    .finally(() => { btn.disabled = false; });
            }

            const noteChapterId = {{ $chapter->id }};
            const notesUrl = "{{ route('notes.store') }}";
            let chapterNotes = @json($chapterNotes ?? []);
            let editingNoteId = null;

            function renderNotes() {
                const box = document.getElementById('chapterNotesList');
                if (!box) return;
                box.innerHTML = '';
                if (!chapterNotes.length) return;

                const head = document.createElement('p');
                head.className = 'sidebar-section-title';
                head.textContent = 'Your notes on this chapter';
                box.appendChild(head);

                chapterNotes.forEach(n => {
                    const item = document.createElement('div');
                    item.className = 'note-item';

                    const text = document.createElement('div');
                    text.className = 'note-item-text';
                    text.textContent = n.content;

                    const actions = document.createElement('div');
                    actions.className = 'note-item-actions';

                    const editBtn = document.createElement('button');
                    editBtn.type = 'button';
                    editBtn.textContent = 'Edit';
                    editBtn.onclick = () => startEdit(n.id);

                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.className = 'note-del';
                    delBtn.textContent = 'Delete';
                    delBtn.onclick = () => deleteNote(n.id);

                    actions.append(editBtn, delBtn);
                    item.append(text, actions);
                    box.appendChild(item);
                });
            }

            function setEditorMode(id) {
                editingNoteId = id;
                document.getElementById('noteModalLabel').textContent = id ? 'Edit note' : 'Add a note';
                document.getElementById('saveNoteBtn').textContent = id ? 'Update note' : 'Save note';
            }

            function startEdit(id) {
                const n = chapterNotes.find(x => x.id === id);
                if (!n) return;
                const field = document.getElementById('noteContent');
                field.value = n.content;
                setEditorMode(id);
                field.focus();
            }

            function deleteNote(id) {
                if (!confirm('Delete this note?')) return;

                fetch(`${notesUrl}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                })
                    .then(r => {
                        if (!r.ok) throw new Error(r.status);
                        chapterNotes = chapterNotes.filter(x => x.id !== id);
                        if (editingNoteId === id) {
                            document.getElementById('noteContent').value = '';
                            setEditorMode(null);
                        }
                        renderNotes();
                        showFlash('Note Deleted', 'success');
                    })
                    .catch(() => showFlash('Could not delete note. Please try again.', 'error'));
            }

            function saveNote() {
                const field = document.getElementById('noteContent');
                const btn = document.getElementById('saveNoteBtn');
                const content = field.value.trim();
                if (!content) { field.focus(); return; }

                btn.disabled = true;
                const isEdit = editingNoteId !== null;

                fetch(isEdit ? `${notesUrl}/${editingNoteId}` : notesUrl, {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(isEdit
                        ? { content: content }
                        : {
                            story_id: noteStoryId,
                            story_chapter_id: noteChapterId,
                            title: noteTitle,
                            content: content,
                            is_private: true
                        })
                })
                    .then(r => {
                        if (!r.ok) throw new Error(r.status);
                        return r.json();
                    })
                    .then(data => {
                        if (isEdit) {
                            chapterNotes = chapterNotes.map(x => x.id === data.note.id ? data.note : x);
                        } else {
                            chapterNotes.unshift(data.note);
                        }
                        field.value = '';
                        setEditorMode(null);
                        renderNotes();
                        bootstrap.Modal.getInstance(document.getElementById('noteModal'))?.hide();
                        showFlash(isEdit ? 'Note Updated' : 'Note Saved', 'success');
                    })
                    .catch(() => showFlash('Could not save note. Please try again.', 'error'))
                    .finally(() => { btn.disabled = false; });
            }

            document.getElementById('noteModal')?.addEventListener('hidden.bs.modal', function () {
                document.getElementById('noteContent').value = '';
                setEditorMode(null);
            });

            renderNotes();


            (function () {
                const panelEl = document.getElementById('ayahPanel');
                if (!panelEl) return;

                const bodyEl = document.getElementById('ayahPanelBody');
                const titleEl = document.getElementById('ayahPanelLabel');
                const fullEl = document.getElementById('ayahPanelFull');
                const previewBase = "{{ url('/ayah-preview') }}";
                let reqId = 0;

                function showMessage(text) {
                    bodyEl.innerHTML = '';
                    const p = document.createElement('p');
                    p.className = 'text-muted small mb-0';
                    p.textContent = text;
                    bodyEl.appendChild(p);
                }

                function render(data) {
                    titleEl.textContent = `${data.surah} · ${titleEl.dataset.ref}`;
                    bodyEl.innerHTML = '';
                    data.ayahs.forEach(a => {
                        const item = document.createElement('div');
                        item.className = 'ayah-panel-item';

                        const num = document.createElement('div');
                        num.className = 'ayah-panel-num';
                        num.textContent = `${data.surah_number}:${a.number}`;

                        const ar = document.createElement('p');
                        ar.className = 'ayah-panel-ar';
                        ar.textContent = a.arabic;

                        const tr = document.createElement('p');
                        tr.className = 'ayah-panel-tr mb-0';
                        tr.textContent = a.text || 'Translation not available for this ayah.';

                        if (data.ayahs.length > 1) item.append(num);
                        item.append(ar, tr);
                        bodyEl.appendChild(item);
                    });

                    if (data.translation_name) {
                        const src = document.createElement('div');
                        src.className = 'ayah-panel-src';
                        src.textContent = data.translation_name;
                        bodyEl.appendChild(src);
                    }
                }

                document.addEventListener('click', function (e) {
                    const chip = e.target.closest('.js-ayah-chip');
                    if (!chip) return;
                    if (e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;
                    e.preventDefault();

                    const { surah, ayah, to } = chip.dataset;
                    const myReq = ++reqId;

                    titleEl.dataset.ref = chip.textContent.trim();
                    titleEl.textContent = titleEl.dataset.ref;
                    fullEl.href = chip.href;
                    showMessage('Loading…');
                    bootstrap.Offcanvas.getOrCreateInstance(panelEl).show();

                    const qs = to ? `?to=${encodeURIComponent(to)}` : '';
                    fetch(`${previewBase}/${surah}/${ayah}${qs}`, { headers: { 'Accept': 'application/json' } })
                        .then(r => {
                            if (!r.ok) throw new Error(r.status);
                            return r.json();
                        })
                        .then(data => { if (myReq === reqId) render(data); })
                        .catch(() => { if (myReq === reqId) showMessage('Could not load this ayah. Please try again.'); });
                });
            })();


        </script>
    @endpush

@endsection