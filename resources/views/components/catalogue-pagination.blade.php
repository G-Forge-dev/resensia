@props([
    'paginator',
    'unit' => 'kartu',
])

@if ($paginator->total() > 0)
    <nav {{ $attributes->class('flex flex-wrap items-center justify-between gap-3 border-t border-line pt-3 font-mono text-[9px] uppercase tracking-[0.1em] text-muted') }} aria-label="Navigasi halaman">
        <p>
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $unit }}
        </p>

        @if ($paginator->hasPages())
            <div class="flex items-center gap-1">
                <button
                    type="button"
                    wire:click="previousPage('{{ $paginator->getPageName() }}')"
                    wire:loading.attr="disabled"
                    @disabled($paginator->onFirstPage())
                    class="inline-flex size-7 items-center justify-center border border-line bg-surface text-muted transition-colors hover:border-ink hover:text-ink disabled:pointer-events-none disabled:opacity-30"
                    aria-label="Halaman sebelumnya"
                >
                    <flux:icon.arrow-left class="size-3.5" />
                </button>

                @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span class="inline-flex size-7 items-center justify-center border border-ink bg-ink text-paper" aria-current="page">
                            {{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    @else
                        <button
                            type="button"
                            wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                            wire:loading.attr="disabled"
                            class="inline-flex size-7 items-center justify-center border border-line bg-surface text-muted transition-colors hover:border-ink hover:text-ink"
                            aria-label="Halaman {{ $page }}"
                        >
                            {{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}
                        </button>
                    @endif
                @endforeach

                <button
                    type="button"
                    wire:click="nextPage('{{ $paginator->getPageName() }}')"
                    wire:loading.attr="disabled"
                    @disabled(! $paginator->hasMorePages())
                    class="inline-flex size-7 items-center justify-center border border-line bg-surface text-muted transition-colors hover:border-ink hover:text-ink disabled:pointer-events-none disabled:opacity-30"
                    aria-label="Halaman berikutnya"
                >
                    <flux:icon.arrow-right class="size-3.5" />
                </button>
            </div>
        @endif
    </nav>
@endif
