@if ($paginator->hasPages())
    <style>
        .pg-nav { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
        .pg-list { display:flex; align-items:center; gap:6px; list-style:none; margin:0; padding:0; }
        .pg-link {
            min-width:34px;
            height:34px;
            padding:0 10px;
            border-radius:9px;
            border:1px solid var(--border);
            background: var(--surface);
            color: var(--ink);
            display:inline-flex;
            align-items:center;
            justify-content:center;
            font-size:13px;
            font-weight:700;
            text-decoration:none;
        }
        .pg-link:hover { border-color: var(--teal); color: var(--teal-dark); }
        .pg-link.active { background: var(--teal); color:#fff; border-color: var(--teal); }
        .pg-link.disabled { opacity:.5; pointer-events:none; }
    </style>

    <nav class="pg-nav" aria-label="Pagination">
        <ul class="pg-list">
            @if ($paginator->onFirstPage())
                <li><span class="pg-link disabled">Prev</span></li>
            @else
                <li><a class="pg-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Prev</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pg-link disabled">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="pg-link active">{{ $page }}</span></li>
                        @else
                            <li><a class="pg-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a class="pg-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a></li>
            @else
                <li><span class="pg-link disabled">Next</span></li>
            @endif
        </ul>
    </nav>
@endif
