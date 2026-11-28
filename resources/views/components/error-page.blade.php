@props([
    'code',
    'title',
    'message',
])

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
            <div class="mx-auto flex h-16 max-w-[1200px] items-center justify-between gap-4 px-4 sm:h-[68px] sm:px-6">
                <a href="{{ route('home') }}" class="inline-flex items-baseline leading-none">
                    <span class="text-[21px] font-black tracking-[0.14em]">RESENSIA</span><span class="text-[21px] font-black text-ochre">.</span>
                </a>

                <a href="{{ route('home') }}" class="inline-flex min-h-8 items-center font-mono text-[9px] font-medium uppercase tracking-[0.14em] text-bone/70 transition-colors hover:text-bone">
                    Katalog
                </a>
            </div>
        </header>

        <main id="konten" class="flex flex-1 items-center justify-center px-4 py-16">
            <div class="w-full max-w-lg border border-line bg-surface">
                <div class="border-t-[6px] border-shell px-6 py-3 font-mono text-[9px] uppercase tracking-[0.14em] text-muted">
                    Kartu katalog / galat
                </div>

                <div class="p-8 text-center sm:p-10">
                    <p class="text-[64px] font-extrabold leading-none tracking-[-0.04em]">{{ $code }}</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-[-0.035em]">{{ $title }}</h1>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $message }}</p>

                    <a href="{{ route('home') }}" class="catalogue-button-accent mt-6">
                        Kembali ke katalog
                    </a>
                </div>
            </div>
        </main>

        <footer class="mt-auto border-t border-line">
            <div class="mx-auto max-w-[1200px] px-4 py-4 text-center font-mono text-[9px] uppercase tracking-[0.12em] text-muted sm:px-6">
                Resensia &mdash; katalog buku &amp; ulasan pembaca.
            </div>
        </footer>
    </body>
</html>
