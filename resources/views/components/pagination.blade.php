@props(['paginator'])

@if ($paginator->lastPage() > 1)
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $start = max(2, $currentPage - 1);
        $end = min($lastPage - 1, $currentPage + 1);
    @endphp

    <nav style="margin-top: 20px;">
        @if ($paginator->onFirstPage())
            <span style="margin-right: 8px; color: #999;">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="margin-right: 8px;">Previous</a>
        @endif

        @if ($currentPage == 1)
            <strong style="margin-right: 8px;">1</strong>
        @else
            <a href="{{ $paginator->url(1) }}" style="margin-right: 8px;">1</a>
        @endif

        @if ($start > 2)
            <span style="margin-right: 8px;">...</span>
        @endif

        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $currentPage)
                <strong style="margin-right: 8px;">{{ $page }}</strong>
            @else
                <a href="{{ $paginator->url($page) }}" style="margin-right: 8px;">{{ $page }}</a>
            @endif
        @endfor

        @if ($end < $lastPage - 1)
            <span style="margin-right: 8px;">...</span>
        @endif

        @if ($lastPage > 1)
            @if ($currentPage == $lastPage)
                <strong style="margin-right: 8px;">{{ $lastPage }}</strong>
            @else
                <a href="{{ $paginator->url($lastPage) }}" style="margin-right: 8px;">{{ $lastPage }}</a>
            @endif
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Next</a>
        @else
            <span style="color: #999;">Next</span>
        @endif
    </nav>
@endif