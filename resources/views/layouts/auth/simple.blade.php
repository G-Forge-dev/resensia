<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-paper text-ink">
        <div class="mx-auto flex min-h-svh w-full max-w-[1200px] flex-col px-4 py-5 sm:px-6">
            <header class="flex items-center justify-between gap-4 border-b border-line pb-4">
                <a href="{{ route('home') }}" wire:navigate class="inline-flex items-baseline leading-none">
                    <span class="text-[20px] font-black tracking-[0.14em]">RESENSIA</span><span class="text-[20px] font-black text-ochre">.</span>
                </a>

                <a href="{{ route('home') }}" wire:navigate class="inline-flex min-h-8 items-center font-mono text-[9px] font-medium uppercase tracking-[0.12em] text-muted transition-colors hover:text-ink">
                    Kembali ke katalog
                </a>
            </header>

            <main class="flex flex-1 items-center justify-center py-10">
                <div class="w-full max-w-md">
                    <div class="catalogue-form border border-line bg-surface">
                        <div class="border-t-[6px] border-shell px-6 py-3 font-mono text-[9px] uppercase tracking-[0.14em] text-muted">
                            Formulir perpustakaan / akses
                        </div>
                        <div class="p-6 sm:p-8">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </main>

            <footer class="mt-auto border-t border-line py-4 text-center font-mono text-[9px] uppercase tracking-[0.12em] text-muted">
                Resensia &mdash; katalog buku &amp; ulasan pembaca.
            </footer>
        </div>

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
