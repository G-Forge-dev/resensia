<?php

use App\Models\Book;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new #[Title('Kelola buku')] class extends Component {
    use WithFileUploads;
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public bool $showForm = false;

    public bool $showDelete = false;

    public ?int $editingId = null;

    public ?int $deletingId = null;

    public string $title = '';

    public string $author = '';

    public ?string $published_year = null;

    public string $synopsis = '';

    /** @var \Illuminate\Http\UploadedFile|null */
    public $cover = null;

    public function mount(): void
    {
        $this->ensureAdmin();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->ensureAdmin();

        $this->resetValidation();
        $this->reset(['editingId', 'title', 'author', 'published_year', 'synopsis', 'cover']);

        $this->showForm = true;
    }

    public function openEdit(int $bookId): void
    {
        $this->ensureAdmin();

        $book = Book::findOrFail($bookId);

        $this->resetValidation();
        $this->editingId = $book->id;
        $this->title = $book->title;
        $this->author = $book->author;
        $this->published_year = $book->published_year === null ? null : (string) $book->published_year;
        $this->synopsis = $book->synopsis;
        $this->cover = null;

        $this->showForm = true;
    }

    public function save(): void
    {
        $this->ensureAdmin();

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'synopsis' => ['required', 'string', 'min:20', 'max:2000'],
            'published_year' => ['nullable', 'integer', 'between:1000,'.now()->year],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'title' => $validated['title'],
            'author' => $validated['author'],
            'synopsis' => $validated['synopsis'],
            'published_year' => $validated['published_year'] === null ? null : (int) $validated['published_year'],
        ];

        if ($this->cover !== null) {
            $stream = fopen('php://temp', 'r+b');

            if ($stream === false) {
                throw new \RuntimeException('Unable to open a temporary stream.');
            }

            fwrite($stream, $this->cover->getContent());
            rewind($stream);

            $data['cover_blob'] = $stream;
            $data['cover_mime'] = $this->cover->getMimeType();
        }

        if ($this->editingId !== null) {
            Book::findOrFail($this->editingId)->update($data);
            $message = 'Perubahan buku tersimpan.';
        } else {
            $data['slug'] = $this->uniqueSlug($validated['title']);
            Book::create($data);
            $message = 'Buku baru ditambahkan.';
        }

        $this->cover = null;
        $this->showForm = false;

        Flux::toast(text: $message);
    }

    public function confirmDelete(int $bookId): void
    {
        $this->ensureAdmin();

        $this->deletingId = $bookId;
        $this->showDelete = true;
    }

    public function deleteBook(): void
    {
        $this->ensureAdmin();

        if ($this->deletingId === null) {
            return;
        }

        Book::findOrFail($this->deletingId)->delete();

        $this->showDelete = false;
        $this->deletingId = null;

        Flux::toast(text: 'Buku dihapus.');
    }

    /**
     * The searchable, paginated book list.
     */
    #[Computed]
    public function books(): LengthAwarePaginator
    {
        $term = mb_strtolower(trim($this->search));

        return Book::query()
            ->select(['id', 'title', 'slug', 'author', 'published_year', 'cover_mime', 'created_at'])
            ->withCount('reviews')
            ->when($term !== '', fn ($query) => $query->whereRaw(
                'lower(title) like ? or lower(author) like ?',
                ["%{$term}%", "%{$term}%"],
            ))
            ->latest()
            ->paginate(12);
    }

    #[Computed]
    public function editingBook(): ?Book
    {
        return $this->editingId === null ? null : Book::find($this->editingId);
    }

    #[Computed]
    public function deletingBook(): ?Book
    {
        return $this->deletingId === null ? null : Book::find($this->deletingId);
    }

    /**
     * Build a unique slug, keeping existing slugs untouched on edit.
     */
    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'buku';
        $slug = $base;
        $suffix = 2;

        while (Book::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
};
?>

<div class="mx-auto max-w-[1200px] px-4 pb-16 pt-6 sm:px-6 lg:pt-8">
    <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-2 font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-muted transition-colors hover:text-ink">
        <flux:icon.arrow-left class="size-3.5" />
        Kembali ke katalog
    </a>

    <div class="mt-5 flex flex-wrap items-end justify-between gap-4 border-b border-line pb-4">
        <div>
            <h1 class="text-[40px] font-extrabold leading-[0.92] tracking-[-0.04em] sm:text-[50px]">Kelola buku.</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-muted">Tambah, ubah, dan hapus kartu buku. Ulasan pembaca ikut terhapus saat buku dihapus.</p>
        </div>

        <button type="button" wire:click="openCreate" class="catalogue-button-accent">
            <flux:icon.plus class="size-3.5" />
            Tambah buku
        </button>
    </div>

    <div class="mt-5 flex flex-wrap items-end justify-between gap-3">
        <div class="w-full max-w-sm">
            <label for="admin-search" class="mono-label">Cari kartu</label>
            <div class="relative mt-1.5">
                <flux:icon.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted" />
                <input
                    id="admin-search"
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari judul atau penulis..."
                    autocomplete="off"
                    class="catalogue-field pl-9 pr-9 font-mono text-[12px]"
                >
                @if ($search !== '')
                    <button type="button" wire:click="$set('search', '')" class="absolute right-2 top-1/2 inline-flex size-6 -translate-y-1/2 items-center justify-center text-muted transition-colors hover:text-stamp" aria-label="Hapus pencarian">
                        <flux:icon.x-mark class="size-4" />
                    </button>
                @endif
            </div>
        </div>

        <p class="font-mono text-[10px] uppercase tracking-[0.08em] text-muted">{{ $this->books->total() }} kartu</p>
    </div>

    @if ($this->books->isEmpty())
        <div class="mt-4 border border-dashed border-line bg-surface/70 px-6 py-16 text-center">
            <flux:icon.book-open-text class="mx-auto size-9 text-muted/60" />
            <h2 class="mt-4 text-2xl font-extrabold tracking-[-0.03em]">Belum ada buku</h2>
            <p class="mt-2 text-sm text-muted">Tambahkan buku pertama untuk mulai mengisi katalog.</p>
            <button type="button" wire:click="openCreate" class="catalogue-button-accent mt-5">Tambah buku</button>
        </div>
    @else
        <div class="mt-4 border border-line bg-surface">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[880px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-line font-mono text-[9px] uppercase tracking-[0.12em] text-muted">
                            <th class="px-4 py-3 font-medium">Sampul</th>
                            <th class="px-4 py-3 font-medium">Judul</th>
                            <th class="px-4 py-3 font-medium">Penulis</th>
                            <th class="px-4 py-3 font-medium">Tahun</th>
                            <th class="px-4 py-3 font-medium">Ulasan</th>
                            <th class="px-4 py-3 text-end font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->books as $book)
                            <tr wire:key="admin-book-{{ $book->id }}" class="border-b border-line/70 last:border-0 hover:bg-paper/50">
                                <td class="px-4 py-3">
                                    <div class="h-14 w-10 overflow-hidden border border-line bg-paper">
                                        <x-book-cover :book="$book" class="h-full w-full object-cover" />
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-sm font-semibold leading-snug">{{ $book->title }}</p>
                                    <p class="mt-0.5 font-mono text-[8px] uppercase tracking-[0.08em] text-muted">R.{{ str_pad((string) $book->id, 2, '0', STR_PAD_LEFT) }} / {{ $book->slug }}</p>
                                </td>
                                <td class="px-4 py-3 text-sm text-muted">{{ $book->author }}</td>
                                <td class="px-4 py-3 font-mono text-[10px] text-muted">{{ $book->published_year ?? '—' }}</td>
                                <td class="px-4 py-3 font-mono text-[10px]">{{ $book->reviews_count }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button
                                            type="button"
                                            wire:click="openEdit({{ $book->id }})"
                                            class="inline-flex size-8 items-center justify-center border border-line text-muted transition-colors hover:border-ink hover:text-ink"
                                            aria-label="Edit {{ $book->title }}"
                                        >
                                            <flux:icon.pencil-square class="size-4" />
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="confirmDelete({{ $book->id }})"
                                            class="inline-flex size-8 items-center justify-center border border-line text-muted transition-colors hover:border-stamp hover:text-stamp"
                                            aria-label="Hapus {{ $book->title }}"
                                        >
                                            <flux:icon.trash class="size-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-catalogue-pagination :paginator="$this->books" class="mx-4 my-3" />
        </div>
    @endif

    <flux:modal wire:model="showForm" class="catalogue-modal md:w-[36rem]">
        <form wire:submit="save" class="space-y-5">
            <div class="border-b border-line pb-3">
                <p class="mono-label">Formulir katalog / {{ $editingId === null ? 'baru' : 'edit' }}</p>
                <h2 class="mt-1.5 text-2xl font-extrabold tracking-[-0.035em]">{{ $editingId === null ? 'Tambah buku' : 'Edit buku' }}</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="title" class="mono-label">Judul</label>
                    <input id="title" type="text" wire:model="title" class="catalogue-field mt-1.5" required autofocus>
                    @error('title')
                        <p class="mt-1.5 font-mono text-[10px] text-stamp">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="author" class="mono-label">Penulis</label>
                    <input id="author" type="text" wire:model="author" class="catalogue-field mt-1.5" required>
                    @error('author')
                        <p class="mt-1.5 font-mono text-[10px] text-stamp">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="published_year" class="mono-label">Tahun terbit</label>
                <input id="published_year" type="number" wire:model="published_year" min="1000" max="{{ now()->year }}" placeholder="Contoh: 2005" class="catalogue-field mt-1.5 font-mono text-[12px]">
                @error('published_year')
                    <p class="mt-1.5 font-mono text-[10px] text-stamp">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="synopsis" class="mono-label">Sinopsis</label>
                <textarea id="synopsis" wire:model="synopsis" rows="6" class="catalogue-textarea mt-1.5" placeholder="2–3 kalimat, minimal 20 karakter."></textarea>
                @error('synopsis')
                    <p class="mt-1.5 font-mono text-[10px] text-stamp">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cover" class="mono-label">Sampul</label>
                <div class="mt-2 flex items-start gap-4">
                    <div class="h-24 w-16 shrink-0 overflow-hidden border border-line bg-paper">
                        @if ($cover && str_starts_with($cover->getMimeType(), 'image/'))
                            <img src="{{ $cover->temporaryUrl() }}" alt="Pratinjau sampul" class="h-full w-full object-cover">
                        @elseif ($this->editingBook?->cover_mime)
                            <x-book-cover :book="$this->editingBook" class="h-full w-full object-cover" />
                        @else
                            <img src="{{ asset('images/cover-placeholder.svg') }}" alt="Sampul belum tersedia" class="h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <input id="cover" type="file" wire:model="cover" accept="image/jpeg,image/png,image/webp" class="peer sr-only">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <label for="cover" class="inline-flex cursor-pointer items-center gap-2 border border-line bg-surface px-3 py-2 font-mono text-[9px] font-medium uppercase tracking-[0.1em] text-ink transition-colors hover:border-ink peer-focus-visible:ring-2 peer-focus-visible:ring-ochre peer-focus-visible:ring-offset-2">
                                <flux:icon.photo class="size-3.5" />
                                Pilih file
                            </label>
                            <span class="font-mono text-[9px] text-muted">{{ $cover ? $cover->getClientOriginalName() : 'Belum ada file dipilih' }}</span>
                        </div>
                        <p class="mt-1.5 font-mono text-[9px] leading-relaxed text-muted">JPG, PNG, atau WebP. Maksimal 2 MB. Kosongkan saat edit untuk mempertahankan sampul lama.</p>
                        <p wire:loading wire:target="cover" class="mt-1 font-mono text-[9px] text-stamp">Mengunggah...</p>
                        @error('cover')
                            <p class="mt-1.5 font-mono text-[10px] text-stamp">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                <button type="button" wire:click="$set('showForm', false)" class="catalogue-button-ghost">Batal</button>
                <button type="submit" class="catalogue-button-accent" wire:loading.attr="disabled" wire:target="save">
                    {{ $editingId === null ? 'Simpan buku' : 'Simpan perubahan' }}
                </button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model="showDelete" class="catalogue-modal md:w-[26rem]">
        <div class="space-y-5">
            <div class="border-b border-line pb-3">
                <p class="mono-label">Kartu katalog / hapus</p>
                <h2 class="mt-1.5 text-2xl font-extrabold tracking-[-0.035em]">Hapus buku?</h2>
            </div>

            <p class="text-sm leading-relaxed text-muted">
                <span class="font-semibold text-ink">{{ $this->deletingBook?->title }}</span> akan dihapus permanen beserta seluruh ulasannya.
            </p>

            <div class="flex items-center justify-end gap-2">
                <button type="button" wire:click="$set('showDelete', false)" class="catalogue-button-ghost">Batal</button>
                <button type="button" wire:click="deleteBook" class="catalogue-button-danger" wire:loading.attr="disabled" wire:target="deleteBook">
                    Hapus buku
                </button>
            </div>
        </div>
    </flux:modal>
</div>
