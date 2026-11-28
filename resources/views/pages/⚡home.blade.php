<?php

use App\Models\Book;
use App\Models\Review;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Katalog buku')] class extends Component {
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    /**
     * Reset to the first page whenever the search term changes.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * The filtered, paginated catalog.
     */
    #[Computed]
    public function books(): LengthAwarePaginator
    {
        $term = mb_strtolower(trim($this->search));

        return Book::query()
            ->select(['id', 'title', 'slug', 'author', 'published_year', 'cover_mime', 'created_at'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->when($term !== '', fn ($query) => $query->whereRaw(
                'lower(title) like ? or lower(author) like ?',
                ["%{$term}%", "%{$term}%"],
            ))
            ->latest()
            ->paginate(12);
    }

    #[Computed]
    public function bookCount(): int
    {
        return Book::count();
    }

    #[Computed]
    public function reviewCount(): int
    {
        return Review::count();
    }
};
?>

<div class="mx-auto max-w-[1200px] px-4 pb-16 pt-5 sm:px-6 lg:pt-6">
    <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b border-line pb-4">
        <div class="max-w-2xl">
            <h1 class="text-[50px] font-extrabold leading-[0.9] tracking-[-0.04em] sm:text-[62px] lg:text-[68px]">
                Katalog<br>buku.
            </h1>
            <p class="mt-2 max-w-2xl text-[14px] leading-relaxed text-muted">
                Buku bagus, ulasan jujur &mdash; dari pembaca, untuk pembaca. Cari judul atau penulis, lalu tarik kartunya.
            </p>
        </div>

        <div class="font-mono text-[10px] leading-[1.8] tracking-[0.06em] text-muted sm:text-right md:ml-auto">
            <p class="font-semibold text-ink">{{ $this->bookCount }} kartu &middot; {{ $this->reviewCount }} ulasan</p>
            <p>Disusun dari yang terbaru.</p>
            <p>Setiap pembaca, satu catatan.</p>
        </div>
    </div>

    <section class="mt-3 border border-line bg-[#ded9cc] p-2.5">
        <div class="border-t-[8px] border-shell px-2 pb-2 pt-2.5">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-line pb-2">
                <p class="mono-label shrink-0">Kartu katalog &mdash; semua judul</p>

                <div class="relative ml-auto w-full min-w-0 max-w-[360px] shrink md:max-w-[240px] lg:max-w-[360px]">
                    <label for="search" class="sr-only">Cari kartu</label>
                    <flux:icon.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted" />
                    <input
                        id="search"
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari judul atau penulis..."
                        autocomplete="off"
                        class="catalogue-field h-10 pl-9 pr-9 font-mono text-[11px]"
                    >
                    @if ($search !== '')
                        <button type="button" wire:click="$set('search', '')" class="absolute right-2 top-1/2 inline-flex size-6 -translate-y-1/2 items-center justify-center text-muted transition-colors hover:text-stamp" aria-label="Hapus pencarian">
                            <flux:icon.x-mark class="size-4" />
                        </button>
                    @endif
                </div>

                <span class="shrink-0 border border-ochre bg-ochre/10 px-2 py-1 font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-ochre-deep">
                    Semua kartu / terbaru
                </span>
            </div>

            <p class="mt-1.5 font-mono text-[9px] leading-[1.6] tracking-[0.05em] text-muted" aria-live="polite">
                @if ($search !== '')
                    Hasil untuk &ldquo;{{ $search }}&rdquo; &mdash; {{ $this->books->total() }} buku
                @else
                    {{ $this->books->total() }} buku, diurutkan dari yang terbaru
                @endif
            </p>
        </div>

        @if ($this->books->isEmpty())
            <div class="mx-2 mb-2 border border-dashed border-line bg-surface/70 px-6 py-16 text-center">
                <flux:icon.book-open-text class="mx-auto size-9 text-muted/60" />
                <h2 class="mt-4 text-2xl font-extrabold tracking-[-0.03em]">Tidak ada buku yang cocok</h2>
                <p class="mt-2 text-sm text-muted">Coba kata kunci lain, atau telusuri seluruh katalog.</p>
                <button type="button" wire:click="$set('search', '')" class="catalogue-button-accent mt-5">
                    Lihat semua buku
                </button>
            </div>
        @else
            <div wire:loading.class="opacity-60" wire:target="search, gotoPage, nextPage, previousPage" class="mt-4 grid grid-cols-2 gap-4 px-2 pb-1 transition-opacity md:grid-cols-3 lg:grid-cols-4">
                @foreach ($this->books as $book)
                    @php
                        $pulled = $loop->first && $this->books->onFirstPage() && $search === '';
                        $cardNumber = ($this->books->firstItem() ?? 1) + $loop->index;
                    @endphp

                    <article wire:key="book-{{ $book->id }}" class="group">
                        <a
                            href="{{ route('books.show', $book) }}"
                            wire:navigate
                            class="relative block h-full border border-line bg-surface p-3.5 transition-[transform,box-shadow,border-color] duration-200 ease-out focus-visible:-translate-y-1 {{ $pulled ? '-translate-y-4 border-ink/45 shadow-[0_28px_36px_-18px_rgba(28,29,25,0.68)] hover:-translate-y-5 hover:shadow-[0_34px_42px_-18px_rgba(28,29,25,0.72)]' : 'hover:-translate-y-1 hover:border-ink/40 hover:shadow-[0_14px_24px_-20px_rgba(28,29,25,0.65)]' }}"
                        >
                            @if ($pulled)
                                <span class="absolute -right-px -top-2.5 bg-stamp px-2 py-1 font-mono text-[8px] font-semibold uppercase tracking-[0.14em] text-bone">
                                    Ditarik
                                </span>
                            @endif

                            <span class="absolute left-1/2 top-3 size-2 -translate-x-1/2 rounded-full border border-line bg-paper" aria-hidden="true"></span>

                            <div class="flex items-center justify-between font-mono text-[9px] tracking-[0.05em] text-muted">
                                <span>R.{{ str_pad((string) $book->id, 2, '0', STR_PAD_LEFT) }} / {{ $book->published_year ?? '—' }}</span>
                                <span>{{ str_pad((string) $cardNumber, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            <div class="mt-3 aspect-[2/3] overflow-hidden border border-line/80 bg-paper">
                                <x-book-cover :book="$book" class="h-full w-full object-cover" />
                            </div>

                            <h2 class="mt-3 text-[18px] font-bold leading-[1.12] tracking-[-0.03em]">
                                {{ $book->title }}
                            </h2>

                            <p class="mt-1 font-mono text-[9px] leading-relaxed tracking-[0.03em] text-muted">
                                {{ $book->author }}@if ($book->published_year) &middot; {{ $book->published_year }}@endif
                            </p>

                            <div class="mt-3 flex items-end justify-between gap-2 border-t border-line/70 pt-3">
                                <x-star-rating :rating="$book->reviews_avg_rating" :count="$book->reviews_count" />

                                <span class="inline-flex items-center gap-1 font-mono text-[8px] font-medium uppercase tracking-[0.08em] underline decoration-line underline-offset-4 group-hover:decoration-ink" aria-hidden="true">
                                    <span class="hidden md:inline">Lihat kartu</span>
                                    <flux:icon.arrow-right class="size-3" />
                                </span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <x-catalogue-pagination :paginator="$this->books" class="mx-2 mt-3" />
        @endif
    </section>
</div>
