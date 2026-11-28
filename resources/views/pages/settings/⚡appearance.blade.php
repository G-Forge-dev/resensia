<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Appearance settings')] class extends Component {
    //
}; ?>

<section class="catalogue-form mx-auto w-full max-w-[1200px] px-4 py-8 sm:px-6">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Appearance settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <div class="border border-line bg-paper p-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="mono-label">Mode tampilan</p>
                    <p class="mt-1.5 text-sm leading-relaxed text-muted">Resensia dirancang untuk tampilan terang. Mode gelap belum termasuk dalam cakupan proyek.</p>
                </div>
                <span class="shrink-0 border border-shell bg-shell px-3 py-2 font-mono text-[9px] uppercase tracking-[0.12em] text-bone">Terang</span>
            </div>
        </div>
    </x-pages::settings.layout>
</section>
