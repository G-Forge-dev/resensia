<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-screen flex-col bg-paper text-ink">
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-[2px] focus:bg-ochre focus:px-4 focus:py-2 focus:font-mono focus:text-[10px] focus:uppercase focus:tracking-[0.12em] focus:text-ink">
            Langsung ke konten
        </a>

        <header class="border-b border-shell-deep bg-shell text-bone">
            <div class="mx-auto flex h-16 max-w-[1200px] items-center gap-4 px-4 sm:h-[68px] sm:px-6">
                <a href="{{ route('home') }}" wire:navigate class="inline-flex shrink-0 items-baseline leading-none">
                    <span class="text-[21px] font-black tracking-[0.14em]">RESENSIA</span><span class="text-[21px] font-black text-ochre">.</span>
                </a>

                <nav class="ml-2 flex items-center gap-4 sm:ml-5 sm:gap-5" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}" wire:navigate class="hidden min-h-8 items-center font-mono text-[9px] font-medium uppercase tracking-[0.14em] text-bone/70 transition-colors hover:text-bone sm:inline-flex">
                        Katalog
                    </a>
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('admin') }}" wire:navigate class="hidden min-h-8 items-center font-mono text-[9px] font-medium uppercase tracking-[0.14em] text-bone/70 transition-colors hover:text-bone sm:inline-flex">
                            Panel admin
                        </a>
                    @endif
                </nav>

                @if (request()->routeIs('books.*'))
                    <form action="{{ route('home') }}" method="GET" role="search" class="ml-auto hidden w-full max-w-[320px] md:block">
                        <label for="header-search" class="sr-only">Cari buku</label>
                        <div class="relative">
                            <flux:icon.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted" />
                            <input
                                id="header-search"
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari judul atau penulis..."
                                autocomplete="off"
                                class="h-9 w-full rounded-[2px] border border-bone/20 bg-bone px-3 pl-9 pr-9 font-mono text-[11px] text-ink placeholder:text-muted focus:border-ochre focus:outline-none focus:ring-2 focus:ring-ochre/30"
                            >
                            @if (request('q'))
                                <a href="{{ route('home') }}" class="absolute right-2 top-1/2 inline-flex size-6 -translate-y-1/2 items-center justify-center text-muted transition-colors hover:text-stamp" aria-label="Hapus pencarian">
                                    <flux:icon.x-mark class="size-4" />
                                </a>
                            @endif
                        </div>
                    </form>
                @endif

                <div class="ml-auto flex items-center gap-3 sm:gap-4">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin') }}" wire:navigate class="inline-flex min-h-8 items-center font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-bone/70 hover:text-bone sm:hidden">
                                Admin
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" wire:navigate class="inline-flex min-h-8 max-w-[6.5rem] items-center truncate font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-bone/75 transition-colors hover:text-bone" aria-label="Pengaturan akun">
                            {{ auth()->user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex min-h-8 items-center font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-bone/60 underline decoration-bone/25 underline-offset-4 transition-colors hover:text-bone hover:decoration-bone">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" wire:navigate class="inline-flex min-h-8 items-center font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-bone/70 transition-colors hover:text-bone">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" wire:navigate class="catalogue-button-accent h-9 px-3">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main id="konten" class="flex-1">
            {{ $slot }}
        </main>

        <footer class="mt-auto border-t border-line">
            <div class="mx-auto flex max-w-[1200px] flex-col gap-2 px-4 py-6 font-mono text-[9px] uppercase tracking-[0.12em] text-muted sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p>Resensia — katalog buku &amp; ulasan pembaca.</p>
                <p>Laravel / Livewire / Flux</p>
            </div>
        </footer>

        @persist('toast')
            <div class="pointer-events-none fixed inset-x-0 bottom-0 z-50">
                <flux:toast.group class="pointer-events-auto">
                    <flux:toast />
                </flux:toast.group>
            </div>
        @endpersist

        @fluxScripts
    </body>
</html>
