@php
if (! isset($scrollTo)) {
    $scrollTo = '[data-pagination-section]';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}') || \$el.closest('section') || document.querySelector('main') || document.body).scrollIntoView({ behavior: 'smooth', block: 'start' })
    JS
    : '';
@endphp

<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between gap-3">
            <span>
                {{-- Tombol Sebelumnya --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-gray-300 bg-gray-50 border border-gray-200 cursor-not-allowed rounded-xl">
                        Sebelumnya
                    </span>
                @else
                    @if(method_exists($paginator,'getCursorName'))
                        <button type="button" dusk="previousPage" wire:key="cursor-{{ $paginator->getCursorName() }}-{{ $paginator->previousCursor()->encode() }}" wire:click="setPage('{{$paginator->previousCursor()->encode()}}','{{ $paginator->getCursorName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-emerald-700 bg-white border border-emerald-200 rounded-xl hover:bg-emerald-50 hover:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 active:bg-emerald-100 transition-all cursor-pointer shadow-2xs">
                            Sebelumnya
                        </button>
                    @else
                        <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}" class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-emerald-700 bg-white border border-emerald-200 rounded-xl hover:bg-emerald-50 hover:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 active:bg-emerald-100 transition-all cursor-pointer shadow-2xs">
                            Sebelumnya
                        </button>
                    @endif
                @endif
            </span>

            <span>
                {{-- Tombol Berikutnya --}}
                @if ($paginator->hasMorePages())
                    @if(method_exists($paginator,'getCursorName'))
                        <button type="button" dusk="nextPage" wire:key="cursor-{{ $paginator->getCursorName() }}-{{ $paginator->nextCursor()->encode() }}" wire:click="setPage('{{$paginator->nextCursor()->encode()}}','{{ $paginator->getCursorName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-emerald-700 bg-white border border-emerald-200 rounded-xl hover:bg-emerald-50 hover:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 active:bg-emerald-100 transition-all cursor-pointer shadow-2xs">
                            Berikutnya
                        </button>
                    @else
                        <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}" class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-emerald-700 bg-white border border-emerald-200 rounded-xl hover:bg-emerald-50 hover:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 active:bg-emerald-100 transition-all cursor-pointer shadow-2xs">
                            Berikutnya
                        </button>
                    @endif
                @else
                    <span class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-gray-300 bg-gray-50 border border-gray-200 cursor-not-allowed rounded-xl">
                        Berikutnya
                    </span>
                @endif
            </span>
        </nav>
    @endif
</div>
