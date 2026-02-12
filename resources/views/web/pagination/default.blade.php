@if ($paginator->hasPages())
<div class="col-12">
    <ul class="pagination py-4 mb-0">
        @if ($paginator->onFirstPage())
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}" tabindex="-1">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.8388 17.8146C14.13 18.0873 14.5722 18.0554 14.8268 17.7437C15.0811 17.4317 15.0514 16.9579 14.7604 16.6852L9.76265 12.0001L14.7607 7.31479C15.0519 7.04206 15.0813 6.56828 14.8271 6.25654C14.5725 5.94454 14.1303 5.91267 13.8391 6.18541L8.23917 11.4354C8.08716 11.5777 8 11.7837 8 12.0001C8 12.2166 8.08716 12.4223 8.23917 12.5648L13.8388 17.8146Z" fill="#53585C"/>
                    </svg>
                </a>
            </li>
        @endif


        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
        {{-- "Three Dots" Separator --}}
        @if (is_string($element))
            <li class="disabled" aria-disabled="true">{{ $element }}</li>
        @endif

        {{-- Array Of Links --}}
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <li class="page-item active" aria-current="page"><a class="page-link">{{ $page }}</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach
        @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.1612 6.18543C9.86996 5.9127 9.42776 5.94456 9.1732 6.2563C8.91891 6.5683 8.94864 7.04208 9.2396 7.31481L14.2374 11.9999L9.23934 16.6852C8.94813 16.9579 8.91865 17.4317 9.17295 17.7435C9.4275 18.0555 9.8697 18.0873 10.1609 17.8146L15.7608 12.5646C15.9128 12.4223 16 12.2163 16 11.9999C16 11.7834 15.9128 11.5777 15.7608 11.4352L10.1612 6.18543Z" fill="#53585C"/>
                    </svg>
                </a>
            </li>
        @endif
        
    </ul>
</div>
@endif