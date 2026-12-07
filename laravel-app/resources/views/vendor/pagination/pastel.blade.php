@if ($paginator->hasPages())
    <nav role="navigation"
         aria-label="Pagination Navigation"
         class="flex flex-col items-center justify-between gap-4 sm:flex-row">

        {{-- Informasi halaman --}}
        <p class="text-sm text-slate-500">
            Menampilkan
            <span class="font-semibold tabular-nums text-[#183B63]">{{ $paginator->firstItem() ?? 0 }}</span>
            sampai
            <span class="font-semibold tabular-nums text-[#183B63]">{{ $paginator->lastItem() ?? 0 }}</span>
            dari
            <span class="font-semibold tabular-nums text-[#183B63]">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">

            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                      class="inline-flex h-9 min-w-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-slate-300">
                    &laquo;
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   aria-label="Halaman sebelumnya"
                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-600 transition duration-150 hover:border-[#A9D2C5] hover:bg-[#EDF6F3] hover:text-[#0F766E] focus:outline-none focus:ring-4 focus:ring-[#DDF5EF]">
                    &laquo;
                </a>
            @endif

            {{-- Nomor halaman --}}
            @php
                $start = max(1, $paginator->currentPage() - 2);
                $end = min($paginator->lastPage(), $paginator->currentPage() + 2);
            @endphp

            @if ($start > 1)
                <a href="{{ $paginator->url(1) }}"
                   aria-label="Halaman 1"
                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-600 transition duration-150 hover:border-[#A9D2C5] hover:bg-[#EDF6F3] hover:text-[#0F766E] focus:outline-none focus:ring-4 focus:ring-[#DDF5EF]">
                    1
                </a>

                @if ($start > 2)
                    <span class="px-1.5 text-sm text-slate-400" aria-hidden="true">...</span>
                @endif
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page"
                          class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-[#0F766E] bg-[#0F766E] px-3 text-sm font-bold text-white shadow-sm shadow-[#0F766E]/15">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}"
                       aria-label="Halaman {{ $page }}"
                       class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-600 transition duration-150 hover:border-[#A9D2C5] hover:bg-[#EDF6F3] hover:text-[#0F766E] focus:outline-none focus:ring-4 focus:ring-[#DDF5EF]">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            @if ($end < $paginator->lastPage())
                @if ($end < $paginator->lastPage() - 1)
                    <span class="px-1.5 text-sm text-slate-400" aria-hidden="true">...</span>
                @endif

                <a href="{{ $paginator->url($paginator->lastPage()) }}"
                   aria-label="Halaman {{ $paginator->lastPage() }}"
                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-600 transition duration-150 hover:border-[#A9D2C5] hover:bg-[#EDF6F3] hover:text-[#0F766E] focus:outline-none focus:ring-4 focus:ring-[#DDF5EF]">
                    {{ $paginator->lastPage() }}
                </a>
            @endif

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   aria-label="Halaman berikutnya"
                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-600 transition duration-150 hover:border-[#A9D2C5] hover:bg-[#EDF6F3] hover:text-[#0F766E] focus:outline-none focus:ring-4 focus:ring-[#DDF5EF]">
                    &raquo;
                </a>
            @else
                <span aria-disabled="true"
                      class="inline-flex h-9 min-w-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-slate-300">
                    &raquo;
                </span>
            @endif

        </div>
    </nav>
@endif
