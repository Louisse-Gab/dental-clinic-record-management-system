@props(['submit'])

<div {{ $attributes->merge(['class' => 'md:grid md:grid-cols-3 md:gap-6']) }}>
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <div class="mt-4 md:col-span-2 md:mt-0">
        <form wire:submit="{{ $submit }}">
            <div class="border border-line bg-surface p-4 shadow-sm sm:p-6 {{ isset($actions) ? 'rounded-t-card border-b-0' : 'rounded-card' }}">
                <div class="grid grid-cols-6 gap-5">
                    {{ $form }}
                </div>
            </div>

            @if (isset($actions))
                <div class="flex flex-wrap items-center justify-end gap-3 rounded-b-card border border-line bg-slate-50 px-4 py-3 text-end sm:px-6">
                    {{ $actions }}
                </div>
            @endif
        </form>
    </div>
</div>
