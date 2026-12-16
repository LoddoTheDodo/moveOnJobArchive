@props(["results", "routeName"]);

<nav aria-label="Page navigation" class="d-flex justify-content-center">
    @php
        $I_MAX_FIRST_PAGE = 6;
        $I_LAST_PAGE_DIFF = 5;
        $I_MIN_FIRST_PAGE = 2;
    @endphp
    <ul class="pagination">
        <li @class(["page-item", "disabled" => $results->currentPage() === 1])><a class="page-link" href="{{ route($routeName, ["page" => $results->currentPage() - 1]) }}">Previous</a></li>
        <li @class(["page-item", "active" => $results->currentPage() === 1])><a class="page-link" href="{{ route($routeName, ["page" => 1]) }}" aria-current="{{$results->currentPage() === 1 && "page"}}">1</a></li>

        @if ($results->currentPage() >= $I_MAX_FIRST_PAGE)
            <li class="page-item disabled"><a class="page-link">...</a></li>
        @endif

        @if ($results->currentPage() < $I_MAX_FIRST_PAGE)
            @for ($i = $I_MIN_FIRST_PAGE; $i <= $I_MAX_FIRST_PAGE; $i++)
                <li @class(["page-item", "active" => $results->currentPage() === $i])><a class="page-link" href="{{ route($routeName,   ["page" => $i]) }}" aria-current="{{$results->currentPage() === $i && "page"}}">{{ $i }}</a></li>
            @endfor
        @elseif ($results->currentPage() <= $results->lastPage() - $I_LAST_PAGE_DIFF)
            <li class="page-item"><a href="{{ route($routeName, ["page" => $results->currentPage() - 2]) }}" class="page-link">{{ $results->currentPage() - 2 }}</a></li>
            <li class="page-item"><a href="{{ route($routeName, ["page" => $results->currentPage() - 1]) }}" class="page-link">{{ $results->currentPage() - 1 }}</a></li>
            <li class="page-item active"><a href="{{ route($routeName, ["page" => $results->currentPage()]) }}" class="page-link" aria-current="page">{{ $results->currentPage() }}</a></li>
            <li class="page-item"><a href="{{ route($routeName, ["page" => $results->currentPage() + 1]) }}" class="page-link">{{ $results->currentPage() + 1 }}</a></li>
            <li class="page-item"><a href="{{ route($routeName, ["page" => $results->currentPage() + 2]) }}" class="page-link">{{ $results->currentPage() + 2 }}</a></li>
        @else
            @for ($i = $I_LAST_PAGE_DIFF; $i > 0; $i--)
                <li @class(["page-item", "active" => $results->currentPage() === $results->lastPage() - $i])><a class="page-link" href="{{  route($routeName, ["page" => $results->lastPage() - $i]) }}" aria-current="{{$results->currentPage() === $results->lastPage  () - $i && "page"}}">{{ $results->lastPage() - $i }}</a></li>
            @endfor
        @endif

        @if ($results->currentPage() <= $results->lastPage() - $I_LAST_PAGE_DIFF)
            <li class="page-item disabled"><a class="page-link">...</a></li>
        @endif

        <li class={{"page-item"}}><a class="page-link" href="{{ route($routeName, ["page" => $results->lastPage()]) }}">{{ $results->lastPage() }}</a></li>
        <li @class(["page-item", "disabled" => $results->currentPage() === $results->lastPage()])><a class="page-link" href="{{ route($routeName, ["page" => $results->currentPage() + 1]) }}">Next</a></li>
    </ul>
</nav>
