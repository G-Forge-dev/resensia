<?php

use App\Models\Book;
use App\Models\Review;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Detail buku')] class extends Component {
    use WithPagination;

    public Book $book;

    public int $rating = 0;

    public string $body = '';

    public bool $justReviewed = false;

    public function mount(Book $book): void
    {
        $this->book = $book;
    }

    /**
     * Validate the rating as soon as it changes.
     */
    public function updatedRating(): void
    {
        $this->validateOnly('rating', $this->rules(), $this->messages());
    }

    /**
     * Validate the review text while the member types.
     */
    public function updatedBody(): void
    {
        $this->validateOnly('body', $this->rules(), $this->messages());
    }

    /**
     * Store a review for the current member.
     */
    public function submitReview(): void
    {
        if (! auth()->check()) {
            $this->redirectRoute('login');

            return;
        }

        $validated = $this->validate($this->rules(), $this->messages());

        if ($this->book->reviews()->where('user_id', auth()->id())->exists()) {
            $this->addError('review', 'Kamu sudah mengulas buku ini.');

            return;
        }

        try {
            Review::create([
                'book_id' => $this->book->id,
                'user_id' => auth()->id(),
                'rating' => $validated['rating'],
                'body' => $validated['body'],
            ]);
        } catch (\Illuminate\Database\UniqueConstraintViolationException) {
            $this->addError('review', 'Kamu sudah mengulas buku ini.');

            return;
        }

        $this->justReviewed = true;
        $this->reset('rating', 'body');
        $this->resetPage();
        $this->book->refresh();

        Flux::toast(text: 'Ulasanmu tersimpan.');
    }

    /**
     * Validation rules for a review.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * Friendly validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rating.required' => 'Pilih rating terlebih dahulu.',
            'rating.between' => 'Rating harus antara 1 sampai 5 bintang.',
            'body.required' => 'Tulis ulasanmu terlebih dahulu.',
            'body.min' => 'Ulasan minimal 10 karakter.',
            'body.max' => 'Ulasan maksimal 1000 karakter.',
        ];
    }

    /**
     * Reviews for this book, newest first.
     */
    #[Computed]
    public function reviews(): LengthAwarePaginator
    {
        return $this->book->reviews()
            ->with('user')
            ->latest()
            ->paginate(5);
    }

    /**
     * Average rating, or null when the book has no reviews.
     */
    #[Computed]
    public function ratingAverage(): ?float
    {
        $average = $this->book->reviews()->avg('rating');

        return $average === null ? null : (float) $average;
    }

    #[Computed]
    public function reviewCount(): int
    {
        return $this->book->reviews()->count();
    }

    /**
     * The current member's review, if any.
     */
    #[Computed]
    public function userReview(): ?Review
    {
        if (! auth()->check()) {
            return null;
        }

        return $this->book->reviews()
            ->where('user_id', auth()->id())
            ->first();
    }
};
?>

<div class="mx-auto max-w-[1200px] px-4 pb-16 pt-6 sm:px-6 lg:pt-8">
    <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-2 font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-muted transition-colors hover:text-ink">
        <flux:icon.arrow-left class="size-3.5" />
        Kembali ke katalog
    </a>

    <div class="mt-5 grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)] lg:items-start lg:gap-8">
        <aside class="lg:sticky lg:top-6">
            <div class="border border-line bg-surface p-3">
                <div class="flex items-center justify-between font-mono text-[9px] tracking-[0.05em] text-muted">
                    <span>KARTU R.{{ str_pad((string) $book->id, 2, '0', STR_PAD_LEFT) }}</span>
                    <span>{{ $book->published_year ?? '—' }}</span>
                </div>

                <div class="mt-2.5 aspect-[2/3] overflow-hidden border border-line/80 bg-paper">
                    <x-book-cover :book="$book" class="h-full w-full object-cover" />
                </div>

                <div class="mt-2.5 flex items-center justify-between font-mono text-[8px] uppercase tracking-[0.08em] text-muted">
                    <span class="border border-stamp px-1.5 py-1 text-stamp">{{ $book->cover_mime ? 'Sampul asli' : 'Sampul cadangan' }}</span>
                    <span>1 kartu / 1 buku</span>
                </div>
            </div>

            <dl class="mt-3 border border-line bg-surface p-4 font-mono text-[10px]">
                <div class="flex items-center justify-between gap-4 border-b border-line/70 pb-2">
                    <dt class="uppercase tracking-[0.08em] text-muted">Rating</dt>
                    <dd class="font-semibold text-stamp">
                        @if ($this->ratingAverage === null)
                            &mdash;
                        @else
                            {{ number_format($this->ratingAverage, 1, ',', '.') }} / 5
                        @endif
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-line/70 py-2">
                    <dt class="uppercase tracking-[0.08em] text-muted">Ulasan</dt>
                    <dd class="font-semibold">{{ $this->reviewCount }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 pt-2">
                    <dt class="uppercase tracking-[0.08em] text-muted">Terbit</dt>
                    <dd class="font-semibold">{{ $book->published_year ?? '—' }}</dd>
                </div>
            </dl>
        </aside>

        <div class="min-w-0">
            <article class="border border-line bg-surface p-5 sm:p-7">
                <div class="flex items-center justify-between border-b border-line pb-3 font-mono text-[9px] tracking-[0.1em] text-muted">
                    <span>LEMBAR KATALOG / BUKU</span>
                    <span>R.{{ str_pad((string) $book->id, 2, '0', STR_PAD_LEFT) }}</span>
                </div>

                <p class="mt-5 font-mono text-[10px] font-medium uppercase tracking-[0.14em] text-muted">{{ $book->author }}</p>

                <h1 class="mt-2 text-[38px] font-extrabold leading-[0.94] tracking-[-0.04em] sm:text-[50px]">
                    {{ $book->title }}
                </h1>

                <div class="mt-4">
                    <x-star-rating :rating="$this->ratingAverage" :count="$this->reviewCount" />
                </div>

                <div class="mt-6 grid gap-5 border-t border-line pt-5 lg:grid-cols-[minmax(0,1fr)_210px] lg:gap-8">
                    <div>
                        <p class="mono-label">Sinopsis</p>
                        <p class="mt-2 max-w-[65ch] text-[15px] leading-relaxed text-ink/90">{{ $book->synopsis }}</p>
                    </div>

                    <div class="border-t border-line pt-4 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
                        <p class="mono-label">Data kartu</p>
                        <dl class="mt-2 space-y-1.5 font-mono text-[10px]">
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted">Tahun</dt>
                                <dd>{{ $book->published_year ?? '—' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted">Ulasan</dt>
                                <dd>{{ $this->reviewCount }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted">Rating</dt>
                                <dd class="text-stamp">{{ $this->ratingAverage === null ? '—' : number_format($this->ratingAverage, 1, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </article>

            @auth
                @if ($this->userReview)
                    <div class="mt-4 border border-shell/30 bg-shell/5 p-5">
                        <p class="flex items-center gap-2 font-mono text-[10px] font-semibold uppercase tracking-[0.1em] text-shell">
                            <flux:icon.check-circle class="size-4" />
                            Kamu sudah mengulas buku ini
                        </p>
                        <p class="mt-2 text-sm text-muted">Satu pembaca, satu ulasan. Ulasanmu tampil di daftar di bawah.</p>
                    </div>
                @else
                    <form wire:submit="submitReview" class="mt-4 border border-line bg-surface p-5 sm:p-6">
                        <div class="flex items-center justify-between border-b border-line pb-3 font-mono text-[9px] tracking-[0.1em] text-muted">
                            <span>SLIP ULASAN / BARU</span>
                            <span>R.{{ str_pad((string) $book->id, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <h2 class="mt-4 text-2xl font-extrabold tracking-[-0.03em]">Tulis ulasanmu</h2>
                        <p class="mt-1 text-sm text-muted">Ceritakan apa yang kamu rasakan setelah membaca buku ini.</p>

                        <fieldset class="mt-5">
                            <legend class="mono-label">Rating</legend>
                            <div class="mt-2 flex items-center gap-1">
                                @for ($star = 1; $star <= 5; $star++)
                                    <label class="relative cursor-pointer rounded-[2px] p-0.5">
                                        <input type="radio" wire:model.live="rating" value="{{ $star }}" class="peer sr-only">
                                        <span aria-hidden="true" class="relative block transition-colors {{ $star <= $rating ? 'text-stamp' : 'text-muted' }} peer-focus-visible:ring-2 peer-focus-visible:ring-ochre peer-focus-visible:ring-offset-2">
                                            <x-star-icon :filled="$star <= $rating" class="size-7" />
                                        </span>
                                        <span class="sr-only">{{ $star }} bintang</span>
                                    </label>
                                @endfor
                                <span class="ml-2 font-mono text-[10px] uppercase tracking-[0.08em] text-muted">
                                    {{ $rating > 0 ? $rating.' / 5' : 'Pilih 1–5' }}
                                </span>
                            </div>
                            @error('rating')
                                <p class="mt-2 font-mono text-[10px] text-stamp">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="mt-5">
                            <label for="body" class="mono-label">Ulasan</label>
                            <textarea
                                id="body"
                                wire:model.live.debounce.500ms="body"
                                rows="5"
                                maxlength="1000"
                                placeholder="Apa yang kamu pikirkan tentang buku ini?"
                                class="catalogue-textarea mt-1.5"
                            ></textarea>
                            @error('body')
                                <p class="mt-2 font-mono text-[10px] text-stamp">{{ $message }}</p>
                            @enderror
                            <p class="mt-1.5 font-mono text-[9px] uppercase tracking-[0.08em] text-muted">Minimal 10 karakter / maksimal 1000</p>
                        </div>

                        @error('review')
                            <p class="mt-3 font-mono text-[10px] text-stamp">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="catalogue-button-accent mt-5" wire:loading.attr="disabled">
                            Kirim ulasan
                            <flux:icon.arrow-right class="size-3.5" />
                        </button>
                    </form>
                @endif
            @else
                <div class="mt-4 flex flex-col gap-4 border border-line bg-surface p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div>
                        <p class="mono-label">Slip ulasan / akses</p>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-[-0.03em]">Punya pendapat?</h2>
                        <p class="mt-1 text-sm text-muted">Masuk untuk memberi rating dan menulis ulasan.</p>
                    </div>
                    <a href="{{ route('login') }}" class="catalogue-button-accent shrink-0">
                        Masuk untuk mengulas
                    </a>
                </div>
            @endauth

            <section class="mt-8">
                <div class="flex items-end justify-between gap-4 border-b border-line pb-3">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-[-0.035em]">Ulasan pembaca</h2>
                    </div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.08em] text-muted">{{ $this->reviewCount }} ulasan</p>
                </div>

                @if ($this->reviews->isEmpty())
                    <p class="mt-6 text-sm text-muted">Belum ada ulasan. Jadilah yang pertama.</p>
                @else
                    <div class="mt-4 grid gap-3">
                        @foreach ($this->reviews as $review)
                            <article wire:key="review-{{ $review->id }}" class="border border-line bg-surface p-5 sm:p-6">
                                <div class="flex items-start gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center border border-line bg-paper font-mono text-[10px] font-semibold text-shell">
                                        {{ $review->user->initials() }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                            <h3 class="text-sm font-semibold">{{ $review->user->name }}</h3>
                                            <time datetime="{{ $review->created_at->toDateString() }}" class="font-mono text-[9px] uppercase tracking-[0.06em] text-muted">
                                                {{ $review->created_at->locale('id')->translatedFormat('j F Y') }}
                                            </time>
                                            @if (auth()->id() === $review->user_id)
                                                <span class="border border-stamp px-1.5 py-0.5 font-mono text-[8px] font-semibold uppercase tracking-[0.1em] text-stamp">Ulasanmu</span>
                                            @endif
                                        </div>

                                        <div class="mt-1.5">
                                            <x-star-rating :rating="$review->rating" class="{{ $justReviewed && auth()->id() === $review->user_id ? 'stamp-in' : '' }}" />
                                        </div>

                                        <p class="mt-3 text-[15px] leading-relaxed text-ink/90">{{ $review->body }}</p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <x-catalogue-pagination :paginator="$this->reviews" unit="ulasan" class="mt-4" />
                @endif
            </section>
        </div>
    </div>
</div>
