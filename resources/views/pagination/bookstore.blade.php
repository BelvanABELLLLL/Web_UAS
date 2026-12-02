@if ($paginator->hasPages())
    <nav class="bookstore-pagination d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3"
        aria-label="Navigasi Halaman">

        {{-- Informasi Jumlah Data --}}
        <div class="small" style="color: #788071;">
            Menampilkan
            <span class="fw-bold" style="color: #344331;">
                {{ $paginator->firstItem() ?? 0 }}
            </span>
            –
            <span class="fw-bold" style="color: #344331;">
                {{ $paginator->lastItem() ?? 0 }}
            </span>
            dari
            <span class="fw-bold" style="color: #344331;">
                {{ $paginator->total() }}
            </span>
            data
        </div>

        {{-- Navigasi Halaman --}}
        <ul class="pagination pagination-sm mb-0 flex-wrap justify-content-center">

            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="color: #aaa; background: #f3f3ef; border-color: #e5e5df;">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        aria-label="@lang('pagination.previous')"
                        style="color: #586b48;">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" style="color: #788071;">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link"
                                    style="background: #687c55; border-color: #687c55; color: white;">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link"
                                    href="{{ $url }}"
                                    style="color: #586b48;">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        aria-label="@lang('pagination.next')"
                        style="color: #586b48;">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="color: #aaa; background: #f3f3ef; border-color: #e5e5df;">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif

        </ul>
    </nav>
@endif
